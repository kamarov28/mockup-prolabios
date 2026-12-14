<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\Catalog\CatalogBrowseService;
use App\Services\Content\HomepageService;
use App\Services\Content\PostService;
use App\Services\Catalog\ProductService;
use App\Services\Catalog\SectorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function __construct(
        protected HomepageService $homepage,
        protected PostService $posts,
        protected ProductService $products,
        protected CatalogBrowseService $catalog,
        protected SectorService $sectors,
    ) {}

    public function home()
    {
        $homeData = $this->homepage->getHomepageData();
        $recentPosts = $this->posts->getPosts([], 3);
        $featuredProducts = $this->products->getFeaturedProducts(4);

        return view('welcome', compact('homeData', 'recentPosts', 'featuredProducts'));
    }

    public function profil()
    {
        return view('profil');
    }

    public function produk(Request $request)
    {
        return view('produk', $this->catalog->resolveCatalogViewData($request));
    }

    /**
     * Canonical product detail: /produk/{slug}
     */
    public function detailProduk(string $slug)
    {
        $product = $this->products->getProductBySlug($slug);

        if (! $product && is_numeric($slug)) {
            $product = $this->products->getProductById((int) $slug);
            if ($product && ! empty($product->slug)) {
                return redirect()->route('produk.detail', ['slug' => $product->slug], 301);
            }
        }

        if (! $product) {
            abort(404);
        }

        $this->products->recordViewHit($product);

        return view('detail-produk', compact('product'));
    }

    /**
     * Canonical buy / RFQ add redirect: /produk/{slug}/beli â†’ /produk/{slug}
     */
    public function beliProduk(string $slug)
    {
        $product = $this->products->getProductBySlug($slug);

        if (! $product) {
            abort(404);
        }

        $canonicalSlug = $product->slug ?: $slug;

        return redirect()->route('produk.detail', ['slug' => $canonicalSlug], 301);
    }

    /**
     * Legacy /produk/detail?id=123 â†’ permanent redirect to /produk/{slug}
     */
    public function detailProdukLegacy(Request $request)
    {
        $product = $this->resolveLegacyProduct($request);

        if ($product && ! empty($product->slug)) {
            return redirect()->route('produk.detail', ['slug' => $product->slug], 301);
        }

        if (! $product) {
            abort(404);
        }

        return view('detail-produk', compact('product'));
    }

    /**
     * Legacy /produk/beli?id=123 â†’ permanent redirect to /produk/{slug}
     */
    public function beliProdukLegacy(Request $request)
    {
        $product = $this->resolveLegacyProduct($request);

        if ($product && ! empty($product->slug)) {
            return redirect()->route('produk.detail', ['slug' => $product->slug], 301);
        }

        return redirect()->route('produk.index', [], 301);
    }

    /**
     * Resolve legacy product identifier from query param (id / slug / title).
     */
    private function resolveLegacyProduct(Request $request)
    {
        $identifier = $request->query('id');
        if ($identifier === null || $identifier === '') {
            return null;
        }

        if (is_numeric($identifier)) {
            return $this->products->getProductById((int) $identifier);
        }

        return $this->products->getProductBySlug(Str::slug((string) $identifier))
            ?? $this->products->getProductByTitle((string) $identifier);
    }

    public function sektor(Request $request)
    {
        $sectorList = $this->sectors->getSectors();

        $validIds = array_column($sectorList, 'id');
        $requested = $request->get('s') ?? $request->get('kategori');

        if ($requested && in_array($requested, $validIds, true)) {
            $activeSector = $requested;
        } else {
            $activeSector = count($sectorList) > 0 ? $sectorList[0]['id'] : 'biomolecular';
        }

        $productsPaginated = $this->products->getPaginatedProducts(['sector' => $activeSector], 24);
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

    public function informasi(Request $request, ?string $slug = null)
    {
        $recentPosts = $this->posts->getPosts([], 3);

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
            $currentBlog = $this->posts->getPostBySlug((string) $detail);
            if (! $currentBlog) {
                $currentBlog = $this->posts->getPostBySlug(Str::slug((string) $detail));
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

        $paginatedPosts = $this->posts->getPaginatedPosts($filters, 4);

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
