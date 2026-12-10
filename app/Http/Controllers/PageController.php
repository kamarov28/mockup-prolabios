<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Principal;
use App\Services\HomepageService;
use App\Services\PostService;
use App\Services\ProductService;
use App\Services\SectorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function home(HomepageService $homepage, PostService $posts, ProductService $products)
    {
        $homeData = $homepage->getHomepageData();
        $recentPosts = $posts->getPosts([], 3);
        $featuredProducts = $products->getFeaturedProducts(4);

        return view('welcome', compact('homeData', 'recentPosts', 'featuredProducts'));
    }

    public function profil()
    {
        return view('profil');
    }

    public function produk(Request $request, ProductService $products)
    {
        $searchQuery = trim((string) ($request->query('search') ?? $request->query('s') ?? $request->query('q') ?? ''));
        $rawPrincipal = trim((string) ($request->query('principal') ?? $request->query('prinsipal') ?? ''));
        $rawCategory = trim((string) ($request->query('category') ?? ''));
        $rawSubCategory = trim((string) ($request->query('subcategory') ?? $request->query('sub') ?? ''));

        $principals = Principal::online()
            ->withCount(['categories', 'products'])
            ->orderBy('name')
            ->get();

        // Mode 0: Pencarian Langsung Global (Search Bar)
        if ($searchQuery !== '') {
            $filters = ['search' => $searchQuery];
            if ($rawPrincipal !== '' && strtolower($rawPrincipal) !== 'all') {
                $filters['principal'] = $rawPrincipal;
            }

            $filteredProducts = $products->getPaginatedProducts($filters, 12);
            $matchedIds = collect($filteredProducts->items())->pluck('id')->filter()->all();
            $products->recordSearchHits($matchedIds);

            return view('produk', [
                'viewLevel' => 'search',
                'searchQuery' => $searchQuery,
                'principals' => $principals,
                'selectedPrincipal' => null,
                'principalCategories' => collect(),
                'selectedCategory' => null,
                'subCategories' => collect(),
                'selectedSubCategory' => null,
                'products' => $filteredProducts,
            ]);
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

        // Level 1: Daftar Prinsipal (Frame 41)
        if (! $selectedPrincipal) {
            return view('produk', [
                'viewLevel' => 'principals',
                'searchQuery' => '',
                'principals' => $principals,
                'selectedPrincipal' => null,
                'principalCategories' => collect(),
                'selectedCategory' => null,
                'subCategories' => collect(),
                'selectedSubCategory' => null,
                'products' => collect(),
            ]);
        }

        $principalCategories = $selectedPrincipal->categories;

        // Cari Kategori Utama milik Prinsipal ini
        $selectedCategory = null;
        if ($rawCategory !== '' && strtolower($rawCategory) !== 'all') {
            $selectedCategory = $principalCategories->first(function ($cat) use ($rawCategory) {
                return $cat->key === $rawCategory || Str::slug($cat->name) === Str::slug($rawCategory);
            });
        }

        // Level 2: Profil Prinsipal + Kategori Utama Prinsipal (Frame 42)
        if (! $selectedCategory) {
            $fallbackProducts = collect();

            return view('produk', [
                'viewLevel' => 'principal_detail',
                'searchQuery' => '',
                'principals' => $principals,
                'selectedPrincipal' => $selectedPrincipal,
                'principalCategories' => $principalCategories,
                'selectedCategory' => null,
                'subCategories' => collect(),
                'selectedSubCategory' => null,
                'products' => $fallbackProducts,
            ]);
        }

        $subCategories = $selectedCategory->children;

        // Cari Sub-Kategori milik Kategori ini
        $selectedSubCategory = null;
        if ($rawSubCategory !== '' && strtolower($rawSubCategory) !== 'all') {
            $selectedSubCategory = $subCategories->first(function ($sub) use ($rawSubCategory) {
                return $sub->key === $rawSubCategory || Str::slug($sub->name) === Str::slug($rawSubCategory);
            });
        }

        // Level 3: Daftar Sub-Kategori (Frame 43) — hanya jika kategori memiliki sub-kategori & belum dipilih
        if ($subCategories->isNotEmpty() && ! $selectedSubCategory) {
            return view('produk', [
                'viewLevel' => 'subcategories',
                'searchQuery' => '',
                'principals' => $principals,
                'selectedPrincipal' => $selectedPrincipal,
                'principalCategories' => $principalCategories,
                'selectedCategory' => $selectedCategory,
                'subCategories' => $subCategories,
                'selectedSubCategory' => null,
                'products' => collect(),
            ]);
        }

        // Level 4: Daftar Produk (Frame 44)
        $filters = [
            'principal' => $selectedPrincipal->name,
            'category' => $selectedCategory->key,
        ];
        if ($selectedSubCategory) {
            $filters['sub_category'] = $selectedSubCategory->key;
        }

        $filteredProducts = $products->getPaginatedProducts($filters, 12);

        return view('produk', [
            'viewLevel' => 'products',
            'searchQuery' => '',
            'principals' => $principals,
            'selectedPrincipal' => $selectedPrincipal,
            'principalCategories' => $principalCategories,
            'selectedCategory' => $selectedCategory,
            'subCategories' => $subCategories,
            'selectedSubCategory' => $selectedSubCategory,
            'products' => $filteredProducts,
        ]);
    }



    /**
     * Canonical product detail: /produk/{slug}
     */
    public function detailProduk(string $slug, ProductService $products)
    {
        $product = $products->getProductBySlug($slug);

        if (! $product && is_numeric($slug)) {
            $product = $products->getProductById((int) $slug);
            if ($product && ! empty($product->slug)) {
                return redirect()->route('produk.detail', ['slug' => $product->slug], 301);
            }
        }

        if (! $product) {
            abort(404);
        }

        $products->recordViewHit($product);

        return view('detail-produk', compact('product'));
    }

    /**
     * Canonical buy / RFQ add redirect: /produk/{slug}/beli → /produk/{slug}
     */
    public function beliProduk(string $slug, ProductService $products)
    {
        $product = $products->getProductBySlug($slug);

        if (! $product) {
            abort(404);
        }

        $canonicalSlug = $product->slug ?: $slug;

        return redirect()->route('produk.detail', ['slug' => $canonicalSlug], 301);
    }

    /**
     * Legacy /produk/detail?id=123 → permanent redirect to /produk/{slug}
     */
    public function detailProdukLegacy(Request $request, ProductService $products)
    {
        $product = $this->resolveLegacyProduct($request, $products);

        if ($product && ! empty($product->slug)) {
            return redirect()->route('produk.detail', ['slug' => $product->slug], 301);
        }

        if (! $product) {
            abort(404);
        }

        return view('detail-produk', compact('product'));
    }

    /**
     * Legacy /produk/beli?id=123 → permanent redirect to /produk/{slug}
     */
    public function beliProdukLegacy(Request $request, ProductService $products)
    {
        $product = $this->resolveLegacyProduct($request, $products);

        if ($product && ! empty($product->slug)) {
            return redirect()->route('produk.detail', ['slug' => $product->slug], 301);
        }

        return redirect()->route('produk.index', [], 301);
    }

    /**
     * Resolve legacy product identifier from query param (id / slug / title).
     */
    private function resolveLegacyProduct(Request $request, ProductService $products)
    {
        $identifier = $request->query('id');
        if ($identifier === null || $identifier === '') {
            return null;
        }

        if (is_numeric($identifier)) {
            return $products->getProductById((int) $identifier);
        }

        return $products->getProductBySlug(Str::slug((string) $identifier))
            ?? $products->getProductByTitle((string) $identifier);
    }

    public function sektor(Request $request, SectorService $sectors, ProductService $products)
    {
        $sectorList = $sectors->getSectors();

        $validIds = array_column($sectorList, 'id');
        $requested = $request->get('s') ?? $request->get('kategori');

        if ($requested && in_array($requested, $validIds, true)) {
            $activeSector = $requested;
        } else {
            $activeSector = count($sectorList) > 0 ? $sectorList[0]['id'] : 'biomolecular';
        }

        $productsPaginated = $products->getPaginatedProducts(['sector' => $activeSector], 24);
        $relatedProducts = collect($productsPaginated->items())->take(3);

        return view('sektor', [
            'sectors' => $sectorList,
            'products' => $productsPaginated,
            'activeSector' => $activeSector,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function layanan()
    {
        return view('layanan');
    }

    public function informasi(Request $request, PostService $posts, ?string $slug = null)
    {
        $recentPosts = $posts->getPosts([], 3);

        $categoryCounts = Cache::remember('blog_category_counts', 3600, function () {
            $rows = Post::query()
                ->select('category', DB::raw('COUNT(*) as total'))
                ->whereNotNull('category')
                ->groupBy('category')
                ->get()
                ->keyBy('category');

            $getCt = fn (string $key) => (int) ($rows->get($key)->total ?? 0);

            return [
                'Berita' => $getCt('Berita'),
                'Event' => $getCt('Event'),
                'Info Terkait' => $getCt('Info Terkait') + $getCt('Info'),
                'IPTEK' => $getCt('IPTEK'),
                'Kegiatan' => $getCt('Kegiatan'),
            ];
        });

        $detail = $slug ?? $request->query('detail');
        $currentBlog = null;
        if ($detail) {
            $currentBlog = $posts->getPostBySlug((string) $detail);
            if (! $currentBlog) {
                $currentBlog = $posts->getPostBySlug(Str::slug((string) $detail));
            }
            if (! $currentBlog) {
                abort(404);
            }

            $isPublished = ($currentBlog['status'] ?? '') === 'online'
                && (empty($currentBlog['date']) || substr((string) $currentBlog['date'], 0, 10) <= date('Y-m-d'));

            if (! $isPublished) {
                $isAdmin = auth()->check() && (bool) (auth()->user()->is_admin ?? false);
                if (! $isAdmin) {
                    abort(404);
                }
            }
        }

        $rawKategori = $request->query('kategori');
        $allowedKategori = ['berita', 'event', 'info', 'iptek', 'kegiatan'];
        $selectedCategory = null;
        $filters = [];
        if ($rawKategori && in_array(strtolower($rawKategori), $allowedKategori)) {
            $selectedCategory = strtolower($rawKategori);
            $filters['category'] = $selectedCategory;
        }

        $paginatedPosts = $posts->getPaginatedPosts($filters, 4);

        return view('informasi', [
            'posts' => $paginatedPosts,
            'categoryCounts' => $categoryCounts,
            'currentBlog' => $currentBlog,
            'selectedCategory' => $selectedCategory,
            'recentPosts' => $recentPosts,
        ]);
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function legal(Request $request)
    {
        $activeTab = $request->query('tab', 'privacy');
        if (! in_array($activeTab, ['privacy', 'terms'])) {
            $activeTab = 'privacy';
        }

        return view('legal', compact('activeTab'));
    }

    public function privacy()
    {
        $activeTab = 'privacy';

        return view('legal', compact('activeTab'));
    }

    public function terms()
    {
        $activeTab = 'terms';

        return view('legal', compact('activeTab'));
    }
}
