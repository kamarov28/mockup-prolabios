<?php

namespace App\Services\Catalog;

use App\Models\Principal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CatalogBrowseService
{
    public function __construct(protected ProductService $products) {}

    /**
     * Resolve catalog drill-down state (search -> principals -> principal_detail -> subcategories -> products).
     *
     * @return array<string, mixed>
     */
    public function resolveCatalogViewData(Request $request): array
    {
        $searchQuery = trim((string) ($request->query('search') ?? $request->query('s') ?? $request->query('q') ?? ''));
        $rawPrincipal = trim((string) ($request->query('principal') ?? $request->query('prinsipal') ?? ''));
        $rawCategory = trim((string) ($request->query('category') ?? ''));
        $rawSubCategory = trim((string) ($request->query('subcategory') ?? $request->query('sub') ?? ''));

        $principalOrder = [
            'liofilchem',
            'bioendo',
            'terragene',
            'meizheng',
            'diamidex',
            'vecverse',
            'ifm',
            'leadfluid',
            'ratel',
            'lumeley',
            'yili biotech',
            'biotool',
            'solus scientific',
            'pulse scientific',
            'bnf korea',
            'vision med',
        ];

        $principals = Principal::online()
            ->withCount(['categories', 'products'])
            ->orderBy('name')
            ->get()
            ->sortBy(function (Principal $principal) use ($principalOrder): string {
                $name = strtolower(trim((string) $principal->name));
                foreach ($principalOrder as $index => $keyword) {
                    if (str_contains($name, $keyword)) {
                        return sprintf('%02d_%s', $index, $name);
                    }
                }

                return sprintf('99_%s', $name);
            })
            ->values();

        // Mode 0: Pencarian Langsung Global (Search Bar)
        if ($searchQuery !== '') {
            $filters = ['search' => $searchQuery];
            if ($rawPrincipal !== '' && strtolower($rawPrincipal) !== 'all') {
                $filters['principal'] = $rawPrincipal;
            }

            $filteredProducts = $this->products->getPaginatedProducts($filters, 12);
            $matchedIds = collect($filteredProducts->items())->pluck('id')->filter()->all();
            $this->products->recordSearchHits($matchedIds);

            return [
                'viewLevel' => 'search',
                'searchQuery' => $searchQuery,
                'principals' => $principals,
                'selectedPrincipal' => null,
                'principalCategories' => collect(),
                'selectedCategory' => null,
                'subCategories' => collect(),
                'selectedSubCategory' => null,
                'products' => $filteredProducts,
            ];
        }

        // Cari Prinsipal aktif berdasarkan slug atau nama (backward-compatible)
        $selectedPrincipal = null;
        if ($rawPrincipal !== '' && strtolower($rawPrincipal) !== 'all') {
            $selectedPrincipal = Principal::online()
                ->with(['categories.children'])
                ->where(function ($q) use ($rawPrincipal) {
                    $q->where('slug', $rawPrincipal)
                        ->orWhere('name', $rawPrincipal);
                })
                ->first();
        }

        // Level 1: Daftar Prinsipal
        if (! $selectedPrincipal) {
            return [
                'viewLevel' => 'principals',
                'searchQuery' => '',
                'principals' => $principals,
                'selectedPrincipal' => null,
                'principalCategories' => collect(),
                'selectedCategory' => null,
                'subCategories' => collect(),
                'selectedSubCategory' => null,
                'products' => collect(),
            ];
        }

        $principalCategories = $selectedPrincipal->categories;

        // Cari Kategori Utama milik Prinsipal ini
        $selectedCategory = null;
        if ($rawCategory !== '' && strtolower($rawCategory) !== 'all') {
            $selectedCategory = $principalCategories->first(function ($cat) use ($rawCategory) {
                return $cat->key === $rawCategory || Str::slug($cat->name) === Str::slug($rawCategory);
            });
        }

        // Level 2: Profil Prinsipal + Kategori Utama Prinsipal
        if (! $selectedCategory) {
            return [
                'viewLevel' => 'principal_detail',
                'searchQuery' => '',
                'principals' => $principals,
                'selectedPrincipal' => $selectedPrincipal,
                'principalCategories' => $principalCategories,
                'selectedCategory' => null,
                'subCategories' => collect(),
                'selectedSubCategory' => null,
                'products' => collect(),
            ];
        }

        $subCategories = $selectedCategory->children;

        // Cari Sub-Kategori milik Kategori ini
        $selectedSubCategory = null;
        if ($rawSubCategory !== '' && strtolower($rawSubCategory) !== 'all') {
            $selectedSubCategory = $subCategories->first(function ($sub) use ($rawSubCategory) {
                return $sub->key === $rawSubCategory || Str::slug($sub->name) === Str::slug($rawSubCategory);
            });
        }

        // Level 3: Daftar Sub-Kategori (hanya jika kategori memiliki sub-kategori & belum dipilih)
        if ($subCategories->isNotEmpty() && ! $selectedSubCategory) {
            return [
                'viewLevel' => 'subcategories',
                'searchQuery' => '',
                'principals' => $principals,
                'selectedPrincipal' => $selectedPrincipal,
                'principalCategories' => $principalCategories,
                'selectedCategory' => $selectedCategory,
                'subCategories' => $subCategories,
                'selectedSubCategory' => null,
                'products' => collect(),
            ];
        }

        // Level 4: Daftar Produk
        $filters = [
            'principal' => $selectedPrincipal->name,
            'category' => $selectedCategory->key,
        ];
        if ($selectedSubCategory) {
            $filters['sub_category'] = $selectedSubCategory->key;
        }

        $filteredProducts = $this->products->getPaginatedProducts($filters, 12);

        return [
            'viewLevel' => 'products',
            'searchQuery' => '',
            'principals' => $principals,
            'selectedPrincipal' => $selectedPrincipal,
            'principalCategories' => $principalCategories,
            'selectedCategory' => $selectedCategory,
            'subCategories' => $subCategories,
            'selectedSubCategory' => $selectedSubCategory,
            'products' => $filteredProducts,
        ];
    }
}
