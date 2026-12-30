<?php

namespace App\Services\Catalog;

use App\Models\Principal;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Traits\HandlesImageUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PrincipalService
{
    use HandlesImageUploads;

    public const ACTIVE_PRINCIPALS_CACHE = 'active_principals_v5';

    public function createPrincipal(Request $request): Principal
    {
        $logo = $this->handleImageUpload($request, 'logo_file', 'logo_url', null);
        $profileImages = $this->processDynamicProfileImages($request);

        $principal = DB::transaction(function () use ($request, $logo, $profileImages) {
            $schedulePdf = $this->handlePdfUpload($request, 'schedule_pdf_file', 'schedule_pdf_url', 'remove_schedule_pdf', null);
            $catalogPdf = $this->handlePdfUpload($request, 'catalog_pdf_file', 'catalog_pdf_url', 'remove_catalog_pdf', null);
            $principal = Principal::create([
                'name' => $request->input('name'),
                'address' => $request->input('address'),
                'badge' => $request->input('badge'),
                'description' => $request->input('description'),
                'logo' => $logo,
                'profile_image_1' => $profileImages[0] ?? null,
                'profile_image_2' => $profileImages[1] ?? null,
                'profile_image_3' => $profileImages[2] ?? null,
                'profile_images' => $profileImages,
                'schedule_pdf' => $schedulePdf,
                'catalog_pdf' => $catalogPdf,
                'status' => $request->input('status', 'online'),
            ]);

            $this->syncPrincipalCategories($principal, $request);
            $principal->syncTranslations($request->input('translations.en', []));

            return $principal;
        });

        $this->clearCaches();

        return $principal;
    }

    public function updatePrincipal(Principal $principal, Request $request): Principal
    {
        $logo = $this->handleImageUpload($request, 'logo_file', 'logo_url', $principal->logo);
        $profileImages = $this->processDynamicProfileImages($request);

        DB::transaction(function () use ($principal, $request, $logo, $profileImages) {
            $schedulePdf = $this->handlePdfUpload($request, 'schedule_pdf_file', 'schedule_pdf_url', 'remove_schedule_pdf', $principal->schedule_pdf);
            $catalogPdf = $this->handlePdfUpload($request, 'catalog_pdf_file', 'catalog_pdf_url', 'remove_catalog_pdf', $principal->catalog_pdf);
            $principal->update([
                'name' => $request->input('name'),
                'address' => $request->input('address'),
                'badge' => $request->input('badge'),
                'description' => $request->input('description'),
                'logo' => $logo,
                'profile_image_1' => $profileImages[0] ?? null,
                'profile_image_2' => $profileImages[1] ?? null,
                'profile_image_3' => $profileImages[2] ?? null,
                'profile_images' => $profileImages,
                'schedule_pdf' => $schedulePdf,
                'catalog_pdf' => $catalogPdf,
                'status' => $request->input('status', 'online'),
            ]);

            $this->syncPrincipalCategories($principal, $request);
            $principal->syncTranslations($request->input('translations.en', []));
        });

        $this->clearCaches();

        return $principal;
    }

    public function deletePrincipal(Principal $principal): void
    {
        $usedCount = $principal->products()->count();
        if ($usedCount > 0) {
            throw new \RuntimeException("Prinsipal \"{$principal->name}\" masih terhubung dengan {$usedCount} produk katalog. Silakan pindahkan atau ubah prinsipal pada produk terkait terlebih dahulu.");
        }

        DB::transaction(function () use ($principal) {
            $categories = ProductCategory::where('principal_id', $principal->id)
                ->orderByRaw('parent_id IS NULL')
                ->get();

            foreach ($categories as $category) {
                $category->delete();
            }

            $principal->delete();
        });

        $this->clearCaches();
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function bulkDeletePrincipals(array $ids): int
    {
        $used = Principal::whereIn('id', $ids)->has('products')->pluck('name');
        if ($used->isNotEmpty()) {
            throw new \RuntimeException("Prinsipal berikut masih terhubung dengan produk katalog: {$used->implode(', ')}. Silakan ubah produk terkait terlebih dahulu.");
        }

        $count = DB::transaction(function () use ($ids) {
            $categories = ProductCategory::whereIn('principal_id', $ids)
                ->orderByRaw('parent_id IS NULL')
                ->get();

            foreach ($categories as $category) {
                $category->delete();
            }

            $principals = Principal::whereIn('id', $ids)->get();

            foreach ($principals as $principal) {
                $principal->delete();
            }

            return $principals->count();
        });

        $this->clearCaches();

        return $count;
    }

    public function clearCaches(): void
    {
        Cache::forget(self::ACTIVE_PRINCIPALS_CACHE);
        Cache::forget(ProductService::PRINCIPALS_MAP_CACHE);
        Cache::forget('categories_structure');
    }

    /**
     * @return array<int, string>
     */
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
                $key = $this->generateUniqueCategoryKey($principal->slug.'-'.$catName);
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
                    $subKey = $this->generateUniqueCategoryKey($principal->slug.'-'.$catName.'-'.$subName);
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
        $toDelete = $existingAll->except($keptIds)
            ->sortBy(fn (ProductCategory $cat) => $cat->parent_id === null ? 1 : 0);

        foreach ($toDelete as $removedCat) {
            $usedCount = Product::where(function ($q) use ($removedCat) {
                $q->where('category', $removedCat->key)
                    ->orWhere('sub_category', $removedCat->key);
            })->count();

            if ($usedCount > 0) {
                throw new \RuntimeException("Kategori \"{$removedCat->name}\" tidak dapat dihapus karena masih digunakan oleh {$usedCount} produk. Ubah kategori produk terkait terlebih dahulu.");
            }

            $removedCat->delete();
        }
    }

    private function generateUniqueCategoryKey(string $seed): string
    {
        $base = Str::slug($seed) ?: 'cat-'.Str::lower(Str::random(5));
        $base = Str::limit($base, 85, '');
        $key = $base;
        $i = 2;
        while (ProductCategory::where('key', $key)->exists()) {
            $key = $base.'-'.$i++;
        }

        return $key;
    }
private function handlePdfUpload(Request $request, string $fileField, string $urlField, string $removeField, ?string $current): ?string
    {
        if ($request->boolean($removeField)) {
            return null;
        }

        if ($request->hasFile($fileField) && $request->file($fileField)->isValid()) {
            $path = $request->file($fileField)->store('principals/docs', 'public');
            return 'storage/' . ltrim($path, '/');
        }

        $url = trim((string) $request->input($urlField, ''));
        if ($url !== '') {
            return $url;
        }

        return $current;
    }
}
