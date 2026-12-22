<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HtmlSanitizer;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Principal;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\Catalog\ProductFormService;
use App\Services\Catalog\ProductImportService;
use App\Services\Catalog\ProductService;
use App\Services\Catalog\SectorService;
use App\Services\System\AuditLogger;
use App\Traits\HandlesImageUploads;
use App\Traits\PaginatesQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminProductController extends Controller
{
    use HandlesImageUploads, PaginatesQuery;

    protected ProductService $products;

    protected SectorService $sectors;

    protected ProductFormService $formService;

    private const PRODUCTS_PER_PAGE = 15;

    /** Columns needed for admin list only (skip heavy description / gallery). */
    private const INDEX_COLUMNS = [
        'id',
        'slug',
        'catalog',
        'title',
        'group_key',
        'group_title',
        'variant_label',
        'category',
        'sector',
        'image',
        'price',
        'is_featured',
        'search_hits',
        'created_at',
    ];

    public function __construct(
        ProductService $products,
        SectorService $sectors,
        ProductFormService $formService
    ) {
        $this->products = $products;
        $this->sectors = $sectors;
        $this->formService = $formService;
    }

    public function index(Request $request)
    {
        $query = Product::query()->select(self::INDEX_COLUMNS);

        $search = $request->input('s');
        if ($search) {
            $query->search((string) $search);
        }

        // Tetap gabungkan 1 baris per group_key baik saat browsing maupun search
        $groupSub = (clone $query)
            ->reorder()
            ->select([])
            ->whereNotNull('group_key')
            ->where('group_key', '!=', '')
            ->selectRaw('MIN(id)')
            ->groupBy('group_key');

        $query->where(function ($q) use ($groupSub) {
            $q->whereNull('group_key')
                ->orWhere('group_key', '')
                ->orWhereIn('id', $groupSub);
        });

        $category = $request->input('category');
        if ($category) {
            $query->where('category', $category);
        }

        // Source of truth: product_sector pivot (same as public katalog/sektor)
        $sector = $request->input('sector');
        if ($sector) {
            $query->bySector((string) $sector);
        }

        $principal = $request->input('principal');
        if ($principal) {
            $query->where('principal_id', $principal);
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $featured = $request->input('featured');
        if ($featured === '1' || $featured === 'true') {
            $query->where('is_featured', true);
        }

        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'name_asc' => $query->orderBy('title', 'asc'),
            'name_desc' => $query->orderBy('title', 'desc'),
            'most_searched' => $query->orderByDesc('search_hits')->orderByDesc('id'),
            default => $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };

        ['items' => $products, 'currentPage' => $currentPage, 'totalPages' => $totalPages]
            = $this->paginateQuery($query, $request, self::PRODUCTS_PER_PAGE);

        $groupKeys = collect($products)
            ->map(fn ($item) => is_array($item) ? ($item['group_key'] ?? null) : ($item->group_key ?? null))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $variantMeta = $groupKeys !== []
            ? Product::query()
                ->whereIn('group_key', $groupKeys)
                ->selectRaw('group_key, COUNT(*) as total, MIN(price) as min_price, MAX(price) as max_price, MAX(group_title) as group_title')
                ->groupBy('group_key')
                ->get()
                ->keyBy('group_key')
                ->all()
            : [];

        $variantCounts = array_map(fn ($m) => (int) $m->total, $variantMeta);

        $sectors = $this->sectors->getSectors();
        $categories = ProductCategory::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'key']);
        $principals = \App\Models\Principal::orderBy('name')->get(['id', 'name']);

        return view('admin.products.index', [
            'products' => $products,
            'sectors' => $sectors,
            'categories' => $categories,
            'principals' => $principals,
            'variantCounts' => $variantCounts,
            'variantMeta' => $variantMeta,
            'search' => $search,
            'category' => $category,
            'sector' => $sector,
            'principal' => $principal,
            'sort' => $sort,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'featured' => $featured,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ]);
    }

    public function create()
    {
        $sectors = $this->sectors->getSectors();
        $categories = ProductCategory::whereNull('parent_id')
            ->orderBy('sort_order')->orderBy('name')->get();
        $principals = Principal::orderBy('name')->get();

        $product = [
            'title' => '',
            'catalog' => '',
            'group_key' => '',
            'group_title' => '',
            'variant_label' => '',
            'category' => '',
            'sub_category' => '',
            'sector' => '',
            'principal_id' => '',
            'datasheet_url' => '',
            'msds_url' => '',
            'image' => '',
            'gallery_images' => [],
            'description' => '',
            'is_featured' => false,
        ];

        $variantGroups = Product::query()
            ->whereNotNull('group_key')
            ->where('group_key', '!=', '')
            ->selectRaw('group_key, MAX(group_title) as group_title')
            ->groupBy('group_key')
            ->orderBy('group_key')
            ->get();

        return view('admin.products.form', compact('sectors', 'product', 'categories', 'principals', 'variantGroups'));
    }

    public function store(StoreProductRequest $request)
    {
        $title = $request->input('title');

        if ($this->products->getProductByTitle($title)) {
            return redirect()->back()->withInput()->with('error', 'Produk dengan judul tersebut sudah ada.');
        }

        try {
            $image = $this->handleImageUpload($request, 'image_file', 'image_url', '/images/placeholder.svg', 'uploads', 5242880, true);
            $galleryImages = $this->formService->resolveGalleryImages($request);
            $datasheetUrl = $this->handlePdfUpload($request, 'datasheet_file', 'datasheet_url');
            $msdsUrl = $this->handlePdfUpload($request, 'msds_file', 'msds_url', null, 'msds');

            $product = $this->formService->buildPayload($request, $title, $image, $datasheetUrl, $msdsUrl, $galleryImages);

            $createdProduct = $this->products->addProduct($product);
            if ($createdProduct) {
                $enTrans = $request->input('translations.en', []);
                if (is_array($enTrans) && isset($enTrans['description'])) {
                    $enTrans['description'] = HtmlSanitizer::clean($enTrans['description']);
                }
                $createdProduct->syncTranslations(is_array($enTrans) ? $enTrans : []);
                $this->syncVariants($createdProduct, $request);
            }

            AuditLogger::log('product.create', 'Product', $createdProduct?->id, [
                'title' => $title,
                'catalog' => $product['catalog'],
                'price' => $product['price'],
            ]);

            return redirect()->route('admin.products')->with('success', 'Produk baru berhasil ditambahkan!');
        } catch (\Throwable $e) {
            Log::error('AdminProductController::store - Exception saat menyimpan produk', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    public function edit(int $id)
    {
        $product = $this->products->getProductById($id);
        if (! $product) {
            return redirect()->route('admin.products')->with('error', 'Produk tidak ditemukan.');
        }
        $sectors = $this->sectors->getSectors();
        $categories = ProductCategory::whereNull('parent_id')
            ->orderBy('sort_order')->orderBy('name')->get();
        $principals = Principal::orderBy('name')->get();

        $groupKey = $product['group_key'] ?? ($product->group_key ?? null);
        $childVariants = filled($groupKey)
            ? Product::query()
                ->where('group_key', $groupKey)
                ->where('id', '!=', $id)
                ->orderBy('id')
                ->get(['id', 'variant_label', 'catalog', 'price'])
            : collect();

        return view('admin.products.form', compact('product', 'sectors', 'categories', 'principals', 'childVariants'));
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        $product = $this->products->getProductById($id);
        if (! $product) {
            return redirect()->route('admin.products')->with('error', 'Produk tidak ditemukan.');
        }

        $newTitle = $request->input('title');
        $existing = $this->products->getProductByTitle($newTitle);

        if ($existing && (int) $existing->id !== $id) {
            return redirect()->back()->withInput()->with('error', 'Produk dengan judul baru tersebut sudah ada.');
        }

        $image = $this->handleImageUpload($request, 'image_file', 'image_url', $product['image'] ?? $product->image ?? null, 'uploads', 5242880, true);
        $datasheetUrl = $this->handlePdfUpload($request, 'datasheet_file', 'datasheet_url', $product['datasheet_url'] ?? $product->datasheet_url ?? null);
        $msdsUrl = $this->handlePdfUpload($request, 'msds_file', 'msds_url', $product['msds_url'] ?? $product->msds_url ?? null, 'msds');

        $existingGallery = $product['gallery_images'] ?? $product->gallery_images ?? [];
        if (! is_array($existingGallery)) {
            $existingGallery = [];
        }
        $galleryImages = $this->formService->resolveGalleryImages($request, $existingGallery);

        $updatedProduct = $this->formService->buildPayload($request, $newTitle, $image, $datasheetUrl, $msdsUrl, $galleryImages);

        $this->products->updateProductById($id, $updatedProduct);
        if ($model = Product::find($id)) {
            $enTrans = $request->input('translations.en', []);
            if (is_array($enTrans) && isset($enTrans['description'])) {
                $enTrans['description'] = HtmlSanitizer::clean($enTrans['description']);
            }
            $model->syncTranslations(is_array($enTrans) ? $enTrans : []);
            $this->syncVariants($model, $request);
        }

        AuditLogger::log('product.update', 'Product', $id, [
            'title' => $newTitle,
            'catalog' => $updatedProduct['catalog'],
            'price' => $updatedProduct['price'],
        ]);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function toggleFeatured(int $id)
    {
        $status = $this->products->toggleFeatured($id);
        if ($status === null) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $msg = $status ? 'Produk berhasil ditandai sebagai produk unggulan!' : 'Status produk unggulan berhasil dinonaktifkan.';

        AuditLogger::log('product.toggle_featured', 'Product', $id, [
            'is_featured' => $status,
        ]);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_featured' => $status,
                'message' => $msg,
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    public function destroy(int $id)
    {
        $product = $this->products->getProductById($id);
        $title = $product?->title;
        $catalog = $product?->catalog;

        $this->products->deleteProductById($id);

        AuditLogger::log('product.delete', 'Product', $id, [
            'title' => $title,
            'catalog' => $catalog,
        ]);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus!');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:products,id',
        ]);

        $count = $this->products->deleteProductsByIds($validated['ids']);

        AuditLogger::log('product.bulk_delete', 'Product', null, [
            'count' => $count,
            'ids' => $validated['ids'],
        ]);

        return redirect()->route('admin.products')->with('success', "{$count} produk berhasil dihapus!");
    }

    public function createBulk()
    {
        $sectors = $this->sectors->getSectors();
        $categoriesStructure = $this->products->getCategoriesStructure();
        $principals = Principal::orderBy('name')->get();

        return view('admin.products.bulk-form', compact('sectors', 'categoriesStructure', 'principals'));
    }

    public function storeBulk(Request $request)
    {
        $titles = $request->input('title', []);

        if (! is_array($titles) || count($titles) === 0) {
            return redirect()->back()->with('error', 'Tidak ada data produk yang dikirim.');
        }

        if (count($titles) > ProductFormService::MAX_BULK_PRODUCTS) {
            return redirect()->back()->with('error', 'Maksimal '.ProductFormService::MAX_BULK_PRODUCTS.' produk per sekali submit.');
        }

        $allowedCategoryKeys = array_fill_keys(
            ProductCategory::query()->pluck('key')->filter()->all(),
            true
        );

        ['rows' => $productsToStore, 'skipped' => $skipped] = $this->formService->parseBulkRows(
            $request,
            $titles,
            $allowedCategoryKeys
        );

        $savedCount = count($productsToStore);
        if ($savedCount > 0) {
            $this->products->upsertProducts($productsToStore);

            AuditLogger::log('product.bulk_create', 'Product', null, [
                'saved' => $savedCount,
                'skipped' => $skipped,
            ]);

            $msg = "Berhasil menyimpan {$savedCount} produk secara massal!";
            if ($skipped > 0) {
                $msg .= " ({$skipped} baris dilewati karena data tidak valid.)";
            }

            return redirect()->route('admin.products')->with('success', $msg);
        }

        return redirect()->back()->with('error', 'Tidak ada data produk valid yang disimpan. Pastikan judul dan kategori terisi, dan kategori terdaftar di sistem.');
    }

    public function downloadImportTemplate(ProductImportService $importService)
    {
        $spreadsheet = $importService->generateTemplate();
        $writer = new Xlsx($spreadsheet);

        $filename = 'template-import-produk-prolabios.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function importExcel(Request $request, ProductImportService $importService)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'excel_file.required' => 'Pilih file Excel (.xlsx) atau CSV yang ingin diimpor.',
            'excel_file.mimes' => 'Format file harus berupa Excel (.xlsx, .xls) atau CSV (.csv).',
            'excel_file.max' => 'Ukuran file maksimal 10MB.',
        ]);

        $file = $request->file('excel_file');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'File yang diunggah tidak valid.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, ['xlsx', 'xls', 'csv'], true)) {
            return redirect()->back()->with('error', 'Format file harus berupa .xlsx, .xls, atau .csv.');
        }

        try {
            $result = $importService->import($file);

            if ($result['imported'] > 0) {
                AuditLogger::log('product.import_excel', 'Product', null, [
                    'imported' => $result['imported'],
                    'skipped' => $result['skipped'],
                    'filename' => $file->getClientOriginalName(),
                ]);

                $msg = "Berhasil mengimpor {$result['imported']} produk dari spreadsheet!";
                if ($result['skipped'] > 0) {
                    $msg .= " ({$result['skipped']} baris dilewati karena sudah ada/duplikat atau data kosong.)";
                }

                return redirect()->route('admin.products')->with('success', $msg);
            }

            $errMsg = 'Tidak ada produk baru yang berhasil diimpor.';
            if (! empty($result['errors'])) {
                $errMsg .= ' '.implode(' ', array_slice($result['errors'], 0, 3));
            }

            return redirect()->back()->with('error', $errMsg);
        } catch (\Throwable $e) {
            Log::error('AdminProductController::importExcel - Gagal memproses file Excel', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', config('app.debug') ? 'Gagal memproses file Excel: '.$e->getMessage() : 'Gagal memproses file Excel. Pastikan format kolom sesuai template resmi.');
        }
    }

    private function syncVariants(Product $parent, Request $request): void
    {
        if (! $request->boolean('variants_present')) {
            return;
        }

        $rawRows = $request->input('variants', []);
        $rows = [];
        if (is_array($rawRows)) {
            foreach ($rawRows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $label = trim((string) ($row['label'] ?? ''));
                $catalog = trim((string) ($row['catalog'] ?? ''));
                if ($label === '' && $catalog === '') {
                    continue;
                }
                $rows[] = [
                    'id' => ! empty($row['id']) ? (int) $row['id'] : null,
                    'label' => $label,
                    'catalog' => $catalog,
                    'price' => (float) ($row['price'] ?? 0),
                ];
            }
        }

        $existingGroupKey = $parent->group_key;

        if ($rows === []) {
            if (filled($existingGroupKey)) {
                Product::query()
                    ->where('group_key', $existingGroupKey)
                    ->where('id', '!=', $parent->id)
                    ->delete();
                $parent->forceFill([
                    'group_key' => null,
                    'group_title' => null,
                    'variant_label' => null,
                ])->save();
            }
            return;
        }

        $groupKey = filled($existingGroupKey)
            ? $existingGroupKey
            : Str::limit(Str::slug($parent->title ?: 'produk') . '-' . $parent->id, 191, '');

        $groupTitle = filled($request->input('group_title'))
            ? Str::limit(trim((string) $request->input('group_title')), 255, '')
            : (filled($parent->group_title) ? $parent->group_title : $parent->title);

        $parentLabel = filled($request->input('variant_label'))
            ? Str::limit(trim((string) $request->input('variant_label')), 255, '')
            : $parent->variant_label;

        $parent->forceFill([
            'group_key' => $groupKey,
            'group_title' => $groupTitle,
            'variant_label' => $parentLabel,
        ])->save();

        $keptIds = [$parent->id];
        $shared = [
            'group_key' => $groupKey,
            'group_title' => $groupTitle,
            'description' => $parent->description,
            'datasheet_url' => $parent->datasheet_url,
            'msds_url' => $parent->msds_url,
            'category' => $parent->category,
            'sub_category' => $parent->sub_category,
            'packaging' => $parent->packaging,
            'function' => $parent->function,
            'reference_method' => $parent->reference_method,
            'sector' => $parent->sector,
            'principal_id' => $parent->principal_id,
            'image' => $parent->image,
            'gallery_images' => $parent->gallery_images,
            'is_featured' => (bool) $parent->is_featured,
        ];

        $sectorIds = method_exists($parent, 'sectors')
            ? $parent->sectors()->pluck('sectors.id')->all()
            : [];

        foreach ($rows as $row) {
            $suffix = $row['label'] !== '' ? $row['label'] : $row['catalog'];
            $variantTitle = Str::limit(trim($groupTitle . ' - ' . $suffix), 255, '');

            $data = array_merge($shared, [
                'title' => $variantTitle,
                'catalog' => $row['catalog'],
                'variant_label' => $row['label'] !== '' ? $row['label'] : null,
                'price' => $row['price'],
            ]);

            if ($row['id']) {
                $child = Product::query()
                    ->where('id', $row['id'])
                    ->where('group_key', $groupKey)
                    ->where('id', '!=', $parent->id)
                    ->first();

                if ($child) {
                    $child->forceFill($data)->save();
                    if ($sectorIds !== [] && method_exists($child, 'sectors')) {
                        $child->sectors()->sync($sectorIds);
                    }
                    $keptIds[] = $child->id;
                    continue;
                }
            }

            $newChild = Product::create($data);
            if ($sectorIds !== [] && method_exists($newChild, 'sectors')) {
                $newChild->sectors()->sync($sectorIds);
            }
            $keptIds[] = $newChild->id;
        }

        Product::query()
            ->where('group_key', $groupKey)
            ->whereNotIn('id', $keptIds)
            ->delete();
    }

    public function destroyGalleryItem(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $target = (string) $request->input('path', '');

        if ($target === '') {
            return response()->json(['success' => false, 'message' => 'Path media tidak valid.'], 422);
        }

        $gallery = is_array($product->gallery_images) ? $product->gallery_images : [];
        $updated = array_values(array_filter($gallery, fn ($v) => is_string($v) && $v !== '' && $v !== $target));

        if (count($updated) === count($gallery)) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan di galeri.'], 404);
        }

        $product->gallery_images = $updated;
        $product->save();

        // Hapus file fisik jika berasal dari /storage/uploads/
        if (str_starts_with($target, '/storage/')) {
            $relPath = ltrim(substr($target, strlen('/storage/')), '/');
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($relPath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($relPath);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Media galeri berhasil dihapus.',
            'remaining' => count($updated),
        ]);
    }
}
