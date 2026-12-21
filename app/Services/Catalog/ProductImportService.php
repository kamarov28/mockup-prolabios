<?php

namespace App\Services\Catalog;

use App\Helpers\HtmlSanitizer;
use App\Models\Principal;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Sector;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class ProductImportService
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Generate standard Excel (.xlsx) template for bulk product import.
     */
    public function generateTemplate(): Spreadsheet
    {
        return (new ProductTemplateGenerator)->generate();
    }

    /**
     * Parse and import products from uploaded Excel or CSV file.
     *
     * @return array{success: bool, imported: int, skipped: int, errors: array<string>}
     */
    public function import(UploadedFile $file): array
    {
        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['File spreadsheet tidak dapat dibaca atau rusak: '.$e->getMessage()],
            ];
        }

        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        if (count($rows) <= 1) {
            return [
                'success' => false,
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['File spreadsheet kosong atau hanya berisi baris header.'],
            ];
        }

        // Build lookup tables
        $categoryLookup = [];
        foreach (ProductCategory::all() as $cat) {
            $categoryLookup[strtolower(trim($cat->key))] = $cat->key;
            $categoryLookup[strtolower(trim($cat->name))] = $cat->key;
        }

        $principalIdLookup = [];
        $principalNameLookup = [];
        $principalSlugLookup = [];
        foreach (Principal::all() as $pr) {
            $principalIdLookup[(string) $pr->id] = $pr->id;
            $principalNameLookup[strtolower(trim($pr->name))] = $pr->id;
            $slug = Str::slug($pr->name);
            if ($slug !== '') {
                $principalSlugLookup[$slug] = $pr->id;
            }
        }

        $sectorLookup = [];
        foreach (Sector::all() as $sec) {
            $sectorLookup[(string) $sec->id] = $sec->id;
            $sectorLookup[strtolower(trim($sec->name))] = $sec->id;
        }

        $existingTitles = array_fill_keys(
            Product::query()->pluck('title')->map(fn ($t) => strtolower(trim((string) $t)))->filter()->all(),
            true
        );
        $existingCatalogs = array_fill_keys(
            Product::query()->whereNotNull('catalog')->where('catalog', '!=', '')->pluck('catalog')->map(fn ($c) => strtolower(trim((string) $c)))->filter()->all(),
            true
        );
        $seenTitlesInBatch = [];
        $seenCatalogsInBatch = [];

        $headerRow = reset($rows);
        $colMap = [];
        if (is_array($headerRow)) {
            foreach ($headerRow as $colLetter => $headerText) {
                $norm = strtolower(trim((string) $headerText));
                if (in_array($norm, ['nomor katalog', 'katalog', 'catalog', 'catalogue', 'sku'], true)) {
                    $colMap['catalog'] = $colLetter;
                } elseif (in_array($norm, ['nama produk', 'nama produk *', 'title', 'nama', 'product name'], true)) {
                    $colMap['title'] = $colLetter;
                } elseif (str_starts_with($norm, 'kategori') || $norm === 'category') {
                    $colMap['category'] = $colLetter;
                } elseif (str_starts_with($norm, 'subkategori') || str_starts_with($norm, 'sub-kategori') || str_starts_with($norm, 'sub category') || str_starts_with($norm, 'sub-category') || $norm === 'subcategory' || $norm === 'sub-category') {
                    $colMap['sub_category'] = $colLetter;
                } elseif (in_array($norm, ['kemasan', 'packaging', 'satuan', 'package', 'pack'], true)) {
                    $colMap['packaging'] = $colLetter;
                } elseif (in_array($norm, ['fungsi', 'function', 'aplikasi', 'application'], true)) {
                    $colMap['function'] = $colLetter;
                } elseif (in_array($norm, ['metode referensi', 'method reference', 'metode', 'reference method', 'standard'], true)) {
                    $colMap['reference_method'] = $colLetter;
                } elseif (in_array($norm, ['harga', 'harga (rp)', 'price', 'price list', 'harga produk'], true)) {
                    $colMap['price'] = $colLetter;
                } elseif (in_array($norm, ['stok', 'stock', 'qty'], true)) {
                    $colMap['stock'] = $colLetter;
                } elseif (
                    in_array($norm, ['prinsipal', 'principal', 'brand', 'manufaktur', 'manufacturer', 'merk', 'merek', 'pabrikan', 'nama prinsipal', 'nama principal', 'vendor'], true)
                    || str_contains($norm, 'principal')
                    || str_contains($norm, 'prinsipal')
                    || str_contains($norm, 'brand')
                    || str_contains($norm, 'manufaktur')
                    || str_contains($norm, 'manufacturer')
                    || str_contains($norm, 'pabrikan')
                ) {
                    $colMap['principal'] = $colLetter;
                } elseif (in_array($norm, ['sektor industri', 'sektor', 'sector'], true)) {
                    $colMap['sector'] = $colLetter;
                } elseif (in_array($norm, ['url cover gambar', 'cover', 'image', 'gambar', 'foto'], true)) {
                    $colMap['image'] = $colLetter;
                } elseif (in_array($norm, ['url datasheet pdf', 'datasheet', 'pdf', 'dokumen', 'spesifikasi pdf'], true)) {
                    $colMap['datasheet'] = $colLetter;
                } elseif (in_array($norm, ['url msds pdf', 'url msds', 'msds', 'sds', 'safety data sheet', 'lembar data keselamatan'], true) || str_contains($norm, 'msds') || str_contains($norm, 'sds')) {
                    $colMap['msds'] = $colLetter;
                } elseif (in_array($norm, ['deskripsi produk', 'deskripsi', 'rincian'], true)) {
                    $colMap['description'] = $colLetter;
                } elseif ($norm === 'description' && ! isset($colMap['title'])) {
                    $colMap['title'] = $colLetter;
                }
            }
        }

        $hasMappedHeaders = ! empty($colMap);

        $productsToStore = [];
        $skipped = 0;
        $errors = [];
        $rowIndex = 1;

        foreach ($rows as $row) {
            if ($rowIndex === 1) {
                $rowIndex++;

                continue;
            }
            $rowIndex++;

            $catalog = trim((string) ($row[$colMap['catalog'] ?? 'A'] ?? ''));
            $rawTitle = trim((string) ($row[$colMap['title'] ?? 'B'] ?? ''));
            $rawCategory = trim((string) ($row[$colMap['category'] ?? 'C'] ?? ''));

            if ($rawTitle === '' && $catalog === '' && $rawCategory === '') {
                continue;
            }

            if ($rawTitle === '') {
                $skipped++;
                $errors[] = "Baris {$rowIndex}: Nama produk kosong.";

                continue;
            }

            $titleLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawTitle)), fn ($l) => $l !== ''));
            $extractedTitle = $titleLines[0] ?? $rawTitle;
            $extractedTitle = rtrim($extractedTitle, " ,:\t\n\r\0\x0B");

            $titleAppendedDesc = '';
            if (count($titleLines) > 1) {
                $descLines = array_values(array_filter(array_slice($titleLines, 1), fn ($l) => ! str_starts_with(strtolower($l), 'consist of')));
                $titleAppendedDesc = '<div class="product-composition-list"><p><strong>Komposisi / Rincian:</strong></p><ul>';
                foreach ($descLines as $dLine) {
                    $cleanDLine = preg_replace('/^\d+[\.\)]\s*/', '', $dLine);
                    $titleAppendedDesc .= '<li>'.e($cleanDLine).'</li>';
                }
                $titleAppendedDesc .= '</ul></div>';
            }

            $title = $extractedTitle !== '' ? $extractedTitle : $rawTitle;

            if ($rawCategory === '') {
                $skipped++;
                $errors[] = "Baris {$rowIndex} ('{$title}'): Dilewati karena kolom Kategori wajib diisi.";

                continue;
            }

            $normTitle = strtolower($title);
            $normCatalog = strtolower($catalog);

            if (isset($existingTitles[$normTitle]) || isset($seenTitlesInBatch[$normTitle])) {
                $skipped++;
                $errors[] = "Baris {$rowIndex} ('{$title}'): Dilewati karena judul produk sudah ada di database/file (duplikat).";

                continue;
            }

            if ($catalog !== '' && (isset($existingCatalogs[$normCatalog]) || isset($seenCatalogsInBatch[$normCatalog]))) {
                $skipped++;
                $errors[] = "Baris {$rowIndex} ('{$title}'): Dilewati karena nomor katalog '{$catalog}' sudah ada di database/file (duplikat).";

                continue;
            }

            $seenTitlesInBatch[$normTitle] = true;
            if ($catalog !== '') {
                $seenCatalogsInBatch[$normCatalog] = true;
            }

            $rawPrincipal = isset($colMap['principal']) ? trim((string) ($row[$colMap['principal']] ?? '')) : (! $hasMappedHeaders ? trim((string) ($row['G'] ?? '')) : '');
            $principalId = null;
            if ($rawPrincipal !== '') {
                $normPrincipal = strtolower($rawPrincipal);
                $slugPrincipal = Str::slug($rawPrincipal);

                if (ctype_digit($rawPrincipal) && isset($principalIdLookup[$rawPrincipal])) {
                    $principalId = $principalIdLookup[$rawPrincipal];
                } elseif (isset($principalNameLookup[$normPrincipal])) {
                    $principalId = $principalNameLookup[$normPrincipal];
                } elseif ($slugPrincipal !== '' && isset($principalSlugLookup[$slugPrincipal])) {
                    $principalId = $principalSlugLookup[$slugPrincipal];
                } elseif ($existingPr = Principal::whereRaw('LOWER(TRIM(name)) = ?', [$normPrincipal])->first()) {
                    $principalId = $existingPr->id;
                    $principalIdLookup[(string) $existingPr->id] = $existingPr->id;
                    $principalNameLookup[$normPrincipal] = $existingPr->id;
                    $principalNameLookup[strtolower(trim($existingPr->name))] = $existingPr->id;
                    if ($slugPrincipal !== '') {
                        $principalSlugLookup[$slugPrincipal] = $existingPr->id;
                    }
                } else {
                    if (strlen($normPrincipal) >= 3) {
                        foreach ($principalNameLookup as $existingName => $pId) {
                            if (strlen($existingName) >= 3 && (str_starts_with($normPrincipal, $existingName) || str_starts_with($existingName, $normPrincipal))) {
                                $principalId = $pId;
                                break;
                            }
                        }
                    }

                    if (! $principalId) {
                        $newPr = Principal::firstOrCreate(
                            ['name' => $rawPrincipal],
                            ['status' => 'online']
                        );
                        $principalId = $newPr->id;
                        $principalIdLookup[(string) $newPr->id] = $newPr->id;
                        $principalNameLookup[$normPrincipal] = $newPr->id;
                        $principalNameLookup[strtolower(trim($newPr->name))] = $newPr->id;
                        if ($slugPrincipal !== '') {
                            $principalSlugLookup[$slugPrincipal] = $newPr->id;
                        }

                        Cache::forget(ProductService::PRINCIPALS_MAP_CACHE);
                    }
                }
            }

            $catSlug = Str::slug($rawCategory) ?: ('kategori-'.time());
            $parentCat = ProductCategory::whereNull('parent_id')
                ->when(
                    $principalId !== null,
                    fn ($q) => $q->where('principal_id', $principalId),
                    fn ($q) => $q->whereNull('principal_id')
                )
                ->where(function ($q) use ($rawCategory, $catSlug) {
                    $q->where('key', $catSlug)
                        ->orWhereRaw('LOWER(name) = ?', [strtolower($rawCategory)]);
                })->first();

            if (! $parentCat) {
                $uniqueKey = $catSlug;
                $counter = 1;
                while (ProductCategory::where('key', $uniqueKey)->exists()) {
                    $uniqueKey = $catSlug.'-'.$counter++;
                }

                $parentCat = ProductCategory::create([
                    'principal_id' => $principalId,
                    'key' => $uniqueKey,
                    'name' => $rawCategory,
                    'parent_id' => null,
                    'sort_order' => (ProductCategory::whereNull('parent_id')->where('principal_id', $principalId)->max('sort_order') ?? 0) + 1,
                ]);
            }

            $catKey = $parentCat->key;

            $subCategory = trim((string) ($row[$colMap['sub_category'] ?? 'D'] ?? ''));
            $subCategoryKey = null;

            if ($subCategory !== '') {
                $subSlug = Str::slug($subCategory);
                if ($subSlug === '') {
                    $subSlug = 'sub-'.time();
                }

                $childCat = null;
                if ($parentCat) {
                    $childCat = ProductCategory::where('parent_id', $parentCat->id)
                        ->where(function ($q) use ($subCategory, $subSlug) {
                            $q->where('key', $subSlug)
                                ->orWhereRaw('LOWER(name) = ?', [strtolower($subCategory)]);
                        })->first();

                    if (! $childCat) {
                        $uniqueSubKey = $subSlug;
                        $counter = 1;
                        while (ProductCategory::where('key', $uniqueSubKey)->exists()) {
                            $uniqueSubKey = $subSlug.'-'.$counter++;
                        }

                        $childCat = ProductCategory::create([
                            'principal_id' => $principalId,
                            'key' => $uniqueSubKey,
                            'name' => $subCategory,
                            'parent_id' => $parentCat->id,
                            'sort_order' => (ProductCategory::where('parent_id', $parentCat->id)->max('sort_order') ?? 0) + 1,
                        ]);
                    }
                }

                $subCategoryKey = $childCat ? $childCat->key : $subSlug;
            }

            // Parse harga (dukung float/numeric asli Excel maupun string berformat Rp / titik ribuan)
            $rawPriceVal = isset($colMap['price']) ? ($row[$colMap['price']] ?? 0) : (! $hasMappedHeaders ? ($row['E'] ?? 0) : 0);
            if (is_int($rawPriceVal) || is_float($rawPriceVal)) {
                $price = max(0.0, (float) $rawPriceVal);
            } else {
                $rawPrice = trim((string) $rawPriceVal);
                if (is_numeric($rawPrice)) {
                    $price = max(0.0, (float) $rawPrice);
                } else {
                    $rawPrice = preg_replace('/[.,]00$/', '', $rawPrice);
                    $cleanPrice = preg_replace('/[^\d]/', '', $rawPrice);
                    $price = $cleanPrice !== '' ? (float) $cleanPrice : 0.0;
                }
            }

            $rawStock = isset($colMap['stock']) ? (string) ($row[$colMap['stock']] ?? '0') : (! $hasMappedHeaders ? (string) ($row['F'] ?? '0') : '0');
            $cleanStock = preg_replace('/[^\d]/', '', $rawStock);
            $stock = $cleanStock !== '' ? (int) $cleanStock : 0;


            $rawSector = isset($colMap['sector']) ? trim((string) ($row[$colMap['sector']] ?? '')) : (! $hasMappedHeaders ? trim((string) ($row['H'] ?? '')) : '');
            $matchedSectorIds = [];
            if ($rawSector !== '') {
                $sectorParts = array_map('trim', explode(',', $rawSector));
                foreach ($sectorParts as $part) {
                    if ($part === '') {
                        continue;
                    }
                    $normPart = strtolower($part);
                    if (isset($sectorLookup[$normPart])) {
                        $matchedSectorIds[] = $sectorLookup[$normPart];
                    } else {
                        $foundId = null;
                        foreach ($sectorLookup as $lookupKey => $sectorId) {
                            if (strlen($lookupKey) >= 5 && (str_starts_with($normPart, $lookupKey) || str_starts_with($lookupKey, $normPart))) {
                                $foundId = $sectorId;
                                break;
                            }
                        }

                        if ($foundId) {
                            $matchedSectorIds[] = $foundId;
                        } else {
                            $baseId = Str::slug($part);
                            if ($baseId === '') {
                                $baseId = 'sektor-'.time();
                            }
                            $sectorId = $baseId;
                            $counter = 1;
                            while (Sector::where('id', $sectorId)->exists()) {
                                $sectorId = $baseId.'-'.$counter++;
                            }

                            Sector::create([
                                'id' => $sectorId,
                                'name' => $part,
                                'description' => null,
                                'image' => null,
                            ]);

                            app(SectorService::class)->clearCache();

                            $matchedSectorIds[] = $sectorId;
                            $sectorLookup[$normPart] = $sectorId;
                            $sectorLookup[strtolower($sectorId)] = $sectorId;
                            $sectorLookup[strtolower($part)] = $sectorId;
                        }
                    }
                }
            }
            $sectorCsv = ! empty($matchedSectorIds) ? implode(',', array_unique($matchedSectorIds)) : null;

            $packaging = isset($colMap['packaging']) ? trim((string) ($row[$colMap['packaging']] ?? '')) : (! $hasMappedHeaders && isset($row['I']) && ! preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['I'])) ? trim((string) $row['I']) : '');
            $function = isset($colMap['function']) ? trim((string) ($row[$colMap['function']] ?? '')) : (! $hasMappedHeaders && isset($row['J']) && ! preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['J'])) ? trim((string) $row['J']) : '');
            $refMethod = isset($colMap['reference_method']) ? trim((string) ($row[$colMap['reference_method']] ?? '')) : (! $hasMappedHeaders && isset($row['K']) && ! str_contains(trim((string) $row['K']), '<') && strlen(trim((string) $row['K'])) < 100 ? trim((string) $row['K']) : '');

            $imageUrl = isset($colMap['image']) ? trim((string) ($row[$colMap['image']] ?? '')) : (! $hasMappedHeaders ? (isset($row['L']) ? trim((string) $row['L']) : (isset($row['I']) && preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['I'])) ? trim((string) $row['I']) : '')) : '');
            $datasheetUrl = isset($colMap['datasheet']) ? trim((string) ($row[$colMap['datasheet']] ?? '')) : (! $hasMappedHeaders ? (isset($row['M']) ? trim((string) $row['M']) : (isset($row['J']) && preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['J'])) ? trim((string) $row['J']) : '')) : '');
            $msdsUrl = isset($colMap['msds']) ? trim((string) ($row[$colMap['msds']] ?? '')) : (! $hasMappedHeaders && isset($row['N']) && preg_match('/^(\/|https?:\/\/|storage)/i', trim((string) $row['N'])) ? trim((string) $row['N']) : '');
            $rawDescription = isset($colMap['description']) ? trim((string) ($row[$colMap['description']] ?? '')) : (! $hasMappedHeaders ? (isset($row['O']) ? trim((string) $row['O']) : (isset($row['N']) ? trim((string) $row['N']) : (isset($row['K']) ? trim((string) $row['K']) : ''))) : '');

            $description = $rawDescription;
            if ($titleAppendedDesc !== '') {
                $description = $description !== '' ? $description.'<br><br>'.$titleAppendedDesc : $titleAppendedDesc;
            }

            if (str_starts_with($imageUrl, 'storage/')) {
                $imageUrl = '/'.$imageUrl;
            }
            if (str_starts_with($datasheetUrl, 'storage/')) {
                $datasheetUrl = '/'.$datasheetUrl;
            }
            if (str_starts_with($msdsUrl, 'storage/')) {
                $msdsUrl = '/'.$msdsUrl;
            }

            $safeImage = $this->sanitizeAssetUrl($imageUrl);
            $safeDatasheet = $this->sanitizeAssetUrl($datasheetUrl);
            $safeMsds = $this->sanitizeAssetUrl($msdsUrl);

            $productsToStore[] = [
                'catalog' => Str::limit($catalog, 255, ''),
                'title' => Str::limit($title, 255, ''),
                'category' => $catKey,
                'sub_category' => $subCategoryKey ?: (Str::limit($subCategory, 255, '') ?: null),
                'packaging' => Str::limit($packaging, 255, '') ?: null,
                'function' => ! empty($function) ? HtmlSanitizer::clean($function) : null,
                'reference_method' => Str::limit($refMethod, 500, '') ?: null,
                'sector' => $sectorCsv,
                'principal_id' => $principalId,
                'datasheet_url' => $safeDatasheet,
                'msds_url' => $safeMsds,
                'description' => HtmlSanitizer::clean($description),
                'image' => $safeImage ?? '/images/placeholder.svg',
                'price' => $price,
                'stock' => $stock,
            ];
        }

        $savedCount = count($productsToStore);
        if ($savedCount > 0) {
            $this->productService->upsertProducts($productsToStore);

            $scopes = array_map(
                fn (array $p) => [
                    'principal_id' => $p['principal_id'] ?? null,
                    'category' => (string) $p['category'],
                ],
                $productsToStore
            );
            $this->syncVariantGroupsForScopes($scopes);
        }

        return [
            'success' => $savedCount > 0,
            'imported' => $savedCount,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    /**
     * Auto-detect & gabungkan varian produk dalam principal_id + category yang sama
     * (mencakup produk yang baru diimport DAN produk lama yang sudah ada di DB).
     *
     * @param  array<int, array{principal_id: ?int, category: string}>  $scopes
     */
    protected function syncVariantGroupsForScopes(array $scopes): int
    {
        $uniqueScopes = [];
        foreach ($scopes as $scope) {
            $key = ($scope['principal_id'] ?? 'null').'|'.$scope['category'];
            $uniqueScopes[$key] = $scope;
        }

        $groupedCount = 0;

        foreach ($uniqueScopes as $scope) {
            $products = Product::query()
                ->where('category', $scope['category'])
                ->when(
                    $scope['principal_id'] !== null,
                    fn ($q) => $q->where('principal_id', $scope['principal_id']),
                    fn ($q) => $q->whereNull('principal_id')
                )
                ->orderBy('id')
                ->get(['id', 'title', 'group_key', 'group_title', 'variant_label']);

            if ($products->count() < 2) {
                continue;
            }

            $items = [];
            foreach ($products as $p) {
                $cleanTitle = $this->normalizeTitleForGrouping((string) $p->title);
                $tokens = array_values(array_filter(explode(' ', $cleanTitle)));
                $items[] = [
                    'model' => $p,
                    'tokens' => $tokens,
                    'token_count' => count($tokens),
                ];
            }

            $assigned = [];
            $n = count($items);

            for ($i = 0; $i < $n; $i++) {
                if (isset($assigned[$i])) {
                    continue;
                }

                $cluster = [$i];
                $bestPrefix = null;

                for ($j = $i + 1; $j < $n; $j++) {
                    if (isset($assigned[$j])) {
                        continue;
                    }

                    $prefixLen = $this->commonTokenPrefixLength($items[$i]['tokens'], $items[$j]['tokens']);
                    $minLen = min($items[$i]['token_count'], $items[$j]['token_count']);

                    // Minimal 3 kata awal sama & minimal 60% dari judul terpendek cocok
                    if ($prefixLen >= 3 && ($minLen === 0 ? false : ($prefixLen / $minLen) >= 0.6)) {
                        $cluster[] = $j;
                        if ($bestPrefix === null || $prefixLen < $bestPrefix) {
                            $bestPrefix = $prefixLen;
                        }
                    }
                }

                if (count($cluster) < 2 || $bestPrefix === null) {
                    continue;
                }

                // Ambil group_title dari teks asli baris pertama tanpa simbol ™/® di nama induk
                $rawFirstWords = preg_split('/\s+/', trim((string) $items[$cluster[0]]['model']->title)) ?: [];
                $groupTitleTokens = array_slice($rawFirstWords, 0, $bestPrefix);
                $groupTitle = rtrim(implode(' ', $groupTitleTokens), " ,:-;/");
                $groupTitle = trim((string) preg_replace('/[™®]/u', '', $groupTitle));
                $groupTitle = trim((string) preg_replace('/\s+/', ' ', $groupTitle));

                $prefixSlug = Str::slug($groupTitle);
                if ($prefixSlug === '') {
                    continue;
                }

                $groupKey = ($scope['principal_id'] ?? 'global').':'.Str::slug($scope['category']).':'.$prefixSlug;

                foreach ($cluster as $idx) {
                    $assigned[$idx] = true;
                    $model = $items[$idx]['model'];
                    $rawWords = preg_split('/\s+/', trim((string) $model->title)) ?: [];
                    $diffWords = array_slice($rawWords, $bestPrefix);
                    $variantLabel = ltrim(implode(' ', $diffWords), " ,:-;/");

                    if ($variantLabel === '') {
                        $variantLabel = (string) $model->title;
                    }

                    $model->forceFill([
                        'group_key' => Str::limit($groupKey, 191, ''),
                        'group_title' => Str::limit($groupTitle, 255, ''),
                        'variant_label' => Str::limit($variantLabel, 255, ''),
                    ])->saveQuietly();
                }

                $groupedCount++;
            }
        }

        if ($groupedCount > 0) {
            $this->productService->clearProductsCache();
        }

        return $groupedCount;
    }

    protected function normalizeTitleForGrouping(string $title): string
    {
        $clean = str_replace(['™', '®', '©'], '', $title);
        $clean = strtolower($clean);
        $clean = (string) preg_replace('/[^\p{L}\p{N}\s.\/\-]/u', ' ', $clean);
        $clean = (string) preg_replace('/\s+/', ' ', $clean);

        return trim($clean);
    }

    /**
     * @param  array<int, string>  $a
     * @param  array<int, string>  $b
     */
    protected function commonTokenPrefixLength(array $a, array $b): int
    {
        $limit = min(count($a), count($b));
        $len = 0;
        for ($i = 0; $i < $limit; $i++) {
            if ($a[$i] !== $b[$i]) {
                break;
            }
            $len++;
        }

        return $len;
    }

    protected function sanitizeAssetUrl(string $val): ?string
    {
        if ($val === '' || str_contains($val, '..') || str_contains($val, "\0")) {
            return null;
        }

        if (str_starts_with($val, '/')) {
            return $val;
        }

        $valid = filter_var(filter_var($val, FILTER_SANITIZE_URL), FILTER_VALIDATE_URL);
        if (! $valid || ! in_array(strtolower((string) parse_url($valid, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower((string) parse_url($valid, PHP_URL_HOST));
        if (
            $host === '' ||
            $host === 'localhost' ||
            $host === '0.0.0.0' ||
            $host === '::1' ||
            $host === '[::1]' ||
            str_ends_with($host, '.local') ||
            str_ends_with($host, '.internal') ||
            (filter_var($host, FILTER_VALIDATE_IP) !== false && filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false)
        ) {
            return null;
        }

        return $valid;
    }
}
