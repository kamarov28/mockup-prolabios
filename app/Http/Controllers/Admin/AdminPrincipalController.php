<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrincipalRequest;
use App\Http\Requests\UpdatePrincipalRequest;
use App\Models\Principal;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\AuditLogger;
use App\Services\ProductService;
use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminPrincipalController extends Controller
{
    use HandlesImageUploads;

    private const ACTIVE_PRINCIPALS_CACHE = 'active_principals_v5';

    public function index(Request $request)
    {
        $search = $request->input('s');

        $principals = Principal::query()
            ->withCount(['categories', 'products'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('admin.principals.index', compact('principals', 'search'));
    }

    public function create()
    {
        return view('admin.principals.form');
    }

    public function store(StorePrincipalRequest $request)
    {
        $logo = $this->handleImageUpload($request, 'logo_file', 'logo_url', null);
        $profileImages = $this->processDynamicProfileImages($request);

        $principal = DB::transaction(function () use ($request, $logo, $profileImages) {
            $principal = Principal::create([
                'name' => $request->input('name'),
                'address' => $request->input('address'),
                'description' => $request->input('description'),
                'logo' => $logo,
                'profile_image_1' => $profileImages[0] ?? null,
                'profile_image_2' => $profileImages[1] ?? null,
                'profile_image_3' => $profileImages[2] ?? null,
                'profile_images' => $profileImages,
                'status' => $request->input('status', 'online'),
            ]);

            $this->syncPrincipalCategories($principal, $request);
            $this->syncEnTranslations($principal, $request->input('translations.en', []));

            return $principal;
        });

        Cache::forget(self::ACTIVE_PRINCIPALS_CACHE);
        Cache::forget(ProductService::PRINCIPALS_MAP_CACHE);
        Cache::forget('categories_structure');

        AuditLogger::log('principal.create', 'Principal', $principal->id, [
            'name' => $principal->name,
            'status' => $principal->status,
        ]);

        return redirect()->route('admin.principals')->with('success', 'Prinsipal / Mitra beserta kategori berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $principal = Principal::with(['categories.children'])->find($id);
        if (! $principal) {
            return redirect()->route('admin.principals')->with('error', 'Prinsipal tidak ditemukan.');
        }

        return view('admin.principals.form', compact('principal'));
    }

    public function update(UpdatePrincipalRequest $request, int $id)
    {
        $principal = Principal::find($id);
        if (! $principal) {
            return redirect()->route('admin.principals')->with('error', 'Prinsipal tidak ditemukan.');
        }

        $logo = $this->handleImageUpload($request, 'logo_file', 'logo_url', $principal->logo);
        $profileImages = $this->processDynamicProfileImages($request);

        $oldName = $principal->name;

        try {
            DB::transaction(function () use ($principal, $request, $logo, $profileImages) {
                $principal->update([
                    'name' => $request->input('name'),
                    'address' => $request->input('address'),
                    'description' => $request->input('description'),
                    'logo' => $logo,
                    'profile_image_1' => $profileImages[0] ?? null,
                    'profile_image_2' => $profileImages[1] ?? null,
                    'profile_image_3' => $profileImages[2] ?? null,
                    'profile_images' => $profileImages,
                    'status' => $request->input('status', 'online'),
                ]);

                $this->syncPrincipalCategories($principal, $request);
            $this->syncEnTranslations($principal, $request->input('translations.en', []));
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        Cache::forget(self::ACTIVE_PRINCIPALS_CACHE);
        Cache::forget(ProductService::PRINCIPALS_MAP_CACHE);
        Cache::forget('categories_structure');

        AuditLogger::log('principal.update', 'Principal', $principal->id, [
            'old_name' => $oldName,
            'new_name' => $principal->name,
            'status' => $principal->status,
        ]);

        return redirect()->route('admin.principals')->with('success', 'Prinsipal / Mitra dan struktur kategorinya berhasil diperbarui!');
    }

    private function processDynamicProfileImages(Request $request): array
    {
        $items = $request->input('profile_images_items', []);
        if (! is_array($items)) {
            return [];
        }

        $result = [];
        foreach (array_keys($items) as $idx) {
            $url = $this->handleImageUpload(
                $request,
                "profile_images_items.{$idx}.file",
                "profile_images_items.{$idx}.url",
                null
            );
            if (! empty($url)) {
                $result[] = $url;
            }
        }

        return array_values(array_unique($result));
    }

    /**
     * Sinkronisasi tree Kategori Utama -> Sub-Kategori milik satu prinsipal beserta gambarnya.
     */
    private function syncPrincipalCategories(Principal $principal, Request $request): void
    {
        $categoriesInput = $request->input('categories', []);
        if (! is_array($categoriesInput)) {
            $categoriesInput = [];
        }

        $existingAll = ProductCategory::where('principal_id', $principal->id)->get()->keyBy('id');
        $keptIds = [];

        foreach ($categoriesInput as $catIdx => $catData) {
            $catName = trim((string) ($catData['name'] ?? ''));
            if ($catName === '') {
                continue;
            }

            $catId = ! empty($catData['id']) ? (int) $catData['id'] : null;
            $existingCat = ($catId && $existingAll->has($catId)) ? $existingAll->get($catId) : null;

            $catImage = $this->handleImageUpload(
                $request,
                "categories.{$catIdx}.image_file",
                "categories.{$catIdx}.image_url",
                $existingCat?->image
            );

            if ($existingCat) {
                $existingCat->update([
                    'principal_id' => $principal->id,
                    'parent_id' => null,
                    'name' => $catName,
                    'image' => $catImage,
                    'sort_order' => count($keptIds),
                ]);
                $parentCat = $existingCat;
            } else {
                $key = $this->generateUniqueCategoryKey($principal->slug . '-' . $catName);
                $parentCat = ProductCategory::create([
                    'principal_id' => $principal->id,
                    'parent_id' => null,
                    'key' => $key,
                    'name' => $catName,
                    'image' => $catImage,
                    'sort_order' => count($keptIds),
                ]);
            }

            $keptIds[] = $parentCat->id;

            $subInputs = is_array($catData['subcategories'] ?? null) ? $catData['subcategories'] : [];
            $subOrder = 0;
            foreach ($subInputs as $subIdx => $subData) {
                $subName = trim((string) ($subData['name'] ?? ''));
                if ($subName === '') {
                    continue;
                }

                $subId = ! empty($subData['id']) ? (int) $subData['id'] : null;
                $existingSub = ($subId && $existingAll->has($subId)) ? $existingAll->get($subId) : null;

                $subImage = $this->handleImageUpload(
                    $request,
                    "categories.{$catIdx}.subcategories.{$subIdx}.image_file",
                    "categories.{$catIdx}.subcategories.{$subIdx}.image_url",
                    $existingSub?->image
                );

                if ($existingSub) {
                    $existingSub->update([
                        'principal_id' => $principal->id,
                        'parent_id' => $parentCat->id,
                        'name' => $subName,
                        'image' => $subImage,
                        'sort_order' => $subOrder++,
                    ]);
                    $subCat = $existingSub;
                } else {
                    $subKey = $this->generateUniqueCategoryKey($principal->slug . '-' . $catName . '-' . $subName);
                    $subCat = ProductCategory::create([
                        'principal_id' => $principal->id,
                        'parent_id' => $parentCat->id,
                        'key' => $subKey,
                        'name' => $subName,
                        'image' => $subImage,
                        'sort_order' => $subOrder++,
                    ]);
                }

                $keptIds[] = $subCat->id;
            }
        }

        // Hapus kategori/sub-kategori yang dihapus user dari form (jika tidak dipakai produk)
        $toDelete = $existingAll->except($keptIds);
        foreach ($toDelete as $removedCat) {
            $usedCount = Product::where('principal_id', $principal->id)
                ->where(function ($q) use ($removedCat) {
                    $q->where('category', $removedCat->key)
                      ->orWhere('sub_category', $removedCat->key);
                })
                ->count();

            if ($usedCount > 0) {
                throw new \RuntimeException("Kategori \"{$removedCat->name}\" tidak dapat dihapus karena masih digunakan oleh {$usedCount} produk. Ubah kategori produk terkait terlebih dahulu.");
            }

            $removedCat->delete();
        }
    }

    private function generateUniqueCategoryKey(string $seed): string
    {
        $base = Str::slug($seed) ?: 'cat-' . Str::lower(Str::random(5));
        $base = Str::limit($base, 85, '');
        $key = $base;
        $i = 2;
        while (ProductCategory::where('key', $key)->exists()) {
            $key = $base . '-' . $i++;
        }

        return $key;
    }

    public function destroy(int $id)
    {
        $principal = Principal::find($id);
        if (! $principal) {
            return redirect()->route('admin.principals')->with('error', 'Prinsipal tidak ditemukan.');
        }

        $usedCount = $principal->products()->count();
        if ($usedCount > 0) {
            return redirect()->route('admin.principals')->with('error', "Prinsipal \"{$principal->name}\" masih terhubung dengan {$usedCount} produk katalog. Silakan pindahkan atau ubah prinsipal pada produk terkait terlebih dahulu.");
        }

        $name = $principal->name;
        DB::transaction(function () use ($principal) {
            ProductCategory::where('principal_id', $principal->id)->delete();
            $principal->delete();
        });

        Cache::forget(self::ACTIVE_PRINCIPALS_CACHE);
        Cache::forget(ProductService::PRINCIPALS_MAP_CACHE);
        Cache::forget('categories_structure');

        AuditLogger::log('principal.delete', 'Principal', $id, [
            'name' => $name,
        ]);

        return redirect()->route('admin.principals')->with('success', 'Prinsipal berhasil dihapus!');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:principals,id',
        ]);

        $ids = $validated['ids'];

        $used = Principal::whereIn('id', $ids)->has('products')->pluck('name');
        if ($used->isNotEmpty()) {
            return redirect()->route('admin.principals')
                ->with('error', "Prinsipal berikut masih terhubung dengan produk katalog: {$used->implode(', ')}. Silakan ubah produk terkait terlebih dahulu.");
        }

        $count = DB::transaction(function () use ($ids) {
            ProductCategory::whereIn('principal_id', $ids)->delete();

            return Principal::whereIn('id', $ids)->delete();
        });

        Cache::forget(self::ACTIVE_PRINCIPALS_CACHE);
        Cache::forget(ProductService::PRINCIPALS_MAP_CACHE);
        Cache::forget('categories_structure');

        AuditLogger::log('principal.bulk_delete', 'Principal', null, [
            'count' => $count,
            'ids' => $ids,
        ]);

        return redirect()->route('admin.principals')->with('success', "{$count} prinsipal berhasil dihapus!");
    }

    private function syncEnTranslations(\Illuminate\Database\Eloquent\Model $model, array $fields): void
    {
        $clean = [];
        foreach ($fields as $k => $v) {
            if (is_array($v)) {
                $arr = array_values(array_filter(array_map('trim', $v), fn($item) => $item !== ''));
                if (!empty($arr)) {
                    $clean[$k] = $arr;
                }
            } else {
                $val = trim((string) ($v ?? ''));
                if ($val !== '' && $val !== '<p><br></p>') {
                    $clean[$k] = $val;
                }
            }
        }
        $existing = is_array($model->translations) ? $model->translations : [];
        if (empty($clean)) {
            unset($existing['en']);
        } else {
            $existing['en'] = $clean;
        }
        $model->translations = empty($existing) ? null : $existing;
        $model->saveQuietly();
    }
}
