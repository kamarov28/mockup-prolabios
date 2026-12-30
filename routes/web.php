<?php

use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMediaController;
use App\Http\Controllers\Admin\AdminNewsletterController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminPrincipalController;
use App\Http\Controllers\Admin\AdminProductCategoryController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminRfqController;
use App\Http\Controllers\Admin\AdminSectorController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\NewsletterAuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RfqController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\AdminAuthenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->middleware('throttle:60,1')->name('seo.sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->middleware('throttle:120,1')->name('seo.robots');

Route::get('/health', [HealthController::class, 'check'])->middleware('throttle:30,1')->name('system.health');

Route::get('/locale/{locale}', function (string $locale, Request $request) {
    $request->session()->put('locale', $locale);

    return redirect()->back(fallback: url('/'))
        ->withCookie(cookie('prolabios_locale', $locale, 60 * 24 * 365));
})->whereIn('locale', ['id', 'en'])->name('locale.switch');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil']);
Route::get('/produk', [PageController::class, 'produk'])->middleware('throttle:90,1')->name('produk.index');

Route::get('/produk/detail', [PageController::class, 'detailProdukLegacy'])->name('produk.detail.legacy');
Route::get('/produk/beli', [PageController::class, 'beliProdukLegacy'])->name('produk.beli.legacy');

// Buy page must be registered before /produk/{slug}
Route::get('/produk/{slug}/beli', [PageController::class, 'beliProduk'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('produk.beli');

Route::get('/produk/{slug}', [PageController::class, 'detailProduk'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('produk.detail');

Route::get('/sektor', [PageController::class, 'sektor']);
Route::get('/layanan', [PageController::class, 'layanan']);
Route::get('/informasi/{slug?}', [PageController::class, 'informasi'])->name('informasi');
Route::get('/kontak', [PageController::class, 'kontak']);
Route::get('/legal', [PageController::class, 'legal'])->name('legal');
Route::get('/kebijakan-privasi', [PageController::class, 'privacy'])->name('privacy');
Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('terms');
Route::post('/kontak', [ContactController::class, 'submit'])
    ->middleware('throttle:contact-form')
    ->name('contact.submit');

// Newsletter Subscriber Portal (Liofilchem-style Sector Broadcasts)
Route::prefix('newsletter')->name('newsletter.')->group(function () {
    Route::get('/signup', [NewsletterAuthController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [NewsletterAuthController::class, 'signup'])->middleware('throttle:10,1')->name('signup.submit');
    Route::get('/login', [NewsletterAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [NewsletterAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::post('/logout', [NewsletterAuthController::class, 'logout'])->name('logout');
    Route::get('/account', [NewsletterAuthController::class, 'account'])->name('account');
    Route::post('/account', [NewsletterAuthController::class, 'updatePreferences'])->name('account.update');
    Route::post('/account/reactivate', [NewsletterAuthController::class, 'reactivate'])->name('account.reactivate');

    Route::get('/unsubscribe/{token}', [NewsletterAuthController::class, 'unsubscribe'])->middleware('throttle:20,1')->name('unsubscribe');
});

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->middleware('throttle:admin-login')->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/restore', [CartController::class, 'restore'])->name('cart.restore');
});

Route::get('/rfq/checkout', [RfqController::class, 'checkout'])->name('rfq.checkout');
Route::post('/rfq/submit', [RfqController::class, 'store'])->middleware('throttle:rfq-submission')->name('rfq.store');
Route::get('/rfq/success/{number}', [RfqController::class, 'success'])->middleware('throttle:20,1')->name('rfq.success');

Route::middleware([AdminAuthenticate::class])->prefix('admin')->group(function () {
    // 0. Base Dashboard & Guidelines (Accessible by all logged-in admin roles)
    Route::get('/', [AdminDashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/guide', [AdminDashboardController::class, 'guide'])->name('admin.guide');

    // 1. Super Admin Only: System Settings, Migrations & Admin User Management
    Route::middleware(['can:manage-system'])->group(function () {
        Route::get('/home', [AdminDashboardController::class, 'homeEdit'])->name('admin.home.edit');
        Route::post('/home', [AdminDashboardController::class, 'homeUpdate'])->name('admin.home.update');
        Route::post('/system/migrate', [AdminDashboardController::class, 'runMigration'])->name('admin.migrate');
        Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('admin.analytics.index');
        Route::get('/analytics/data', [AdminAnalyticsController::class, 'data'])->name('admin.analytics.data');
        Route::post('/analytics/upload-credentials', [AdminAnalyticsController::class, 'uploadCredentials'])->name('admin.analytics.upload-credentials');
        Route::post('/analytics/update-property', [AdminAnalyticsController::class, 'updateProperty'])->name('admin.analytics.update-property');

        Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });

    // 2. RFQ & Inquiries Management (Super Admin & Sales Admin)
    Route::middleware(['can:manage-rfq'])->group(function () {
        Route::get('/rfqs', [AdminRfqController::class, 'index'])->name('admin.rfqs.index');
        Route::get('/rfqs/export', [AdminRfqController::class, 'export'])->name('admin.rfqs.export');
        Route::post('/rfqs/bulk-delete', [AdminRfqController::class, 'bulkDestroy'])->name('admin.rfqs.bulk-destroy');
        Route::get('/rfqs/{id}', [AdminRfqController::class, 'show'])->name('admin.rfqs.show');
        Route::match(['post', 'put'], '/rfqs/{id}', [AdminRfqController::class, 'update'])->name('admin.rfqs.update');
        Route::delete('/rfqs/{id}', [AdminRfqController::class, 'destroy'])->name('admin.rfqs.destroy');
    });

    // 3. Product Catalog: Viewing (Super Admin, Product Specialist & Sales)
    Route::middleware(['can:view-catalog'])->group(function () {
        Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products');
    });

    // 4. Product Catalog: Management & Editing (Super Admin & Product Specialist)
    Route::middleware(['can:manage-catalog'])->group(function () {
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
        Route::get('/products/create-bulk', [AdminProductController::class, 'createBulk'])->name('admin.products.create.bulk');
        Route::post('/products/store-bulk', [AdminProductController::class, 'storeBulk'])->name('admin.products.store-bulk');
        Route::get('/products/import/template', [AdminProductController::class, 'downloadImportTemplate'])->name('admin.products.import.template');
        Route::post('/products/import', [AdminProductController::class, 'importExcel'])->name('admin.products.import');
        Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
        Route::post('/products/bulk-delete', [AdminProductController::class, 'bulkDestroy'])->name('admin.products.bulk-destroy');
        Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
        Route::match(['post', 'put'], '/products/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');
        Route::post('/products/{id}/toggle-featured', [AdminProductController::class, 'toggleFeatured'])->name('admin.products.toggle-featured');
        Route::delete('/products/{id}/gallery', [AdminProductController::class, 'destroyGalleryItem'])->name('admin.products.gallery.destroy');
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

        Route::get('/categories', [AdminProductCategoryController::class, 'index'])->name('admin.categories.index');
        Route::get('/categories/create', [AdminProductCategoryController::class, 'create'])->name('admin.categories.create');
        Route::post('/categories', [AdminProductCategoryController::class, 'store'])->name('admin.categories.store');
        Route::get('/categories/{id}/edit', [AdminProductCategoryController::class, 'edit'])->name('admin.categories.edit');
        Route::match(['post', 'put'], '/categories/{id}', [AdminProductCategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{id}', [AdminProductCategoryController::class, 'destroy'])->name('admin.categories.destroy');

        Route::get('/api/subcategories', [AdminProductCategoryController::class, 'apiSubcategories'])->name('admin.api.subcategories');

        Route::get('/sectors', [AdminSectorController::class, 'index'])->name('admin.sectors');
        Route::get('/sectors/create', [AdminSectorController::class, 'create'])->name('admin.sectors.create');
        Route::post('/sectors', [AdminSectorController::class, 'store'])->name('admin.sectors.store');
        Route::post('/sectors/bulk-delete', [AdminSectorController::class, 'bulkDestroy'])->name('admin.sectors.bulk-destroy');
        Route::get('/sectors/{id}/edit', [AdminSectorController::class, 'edit'])->name('admin.sectors.edit');
        Route::match(['post', 'put'], '/sectors/{id}', [AdminSectorController::class, 'update'])->name('admin.sectors.update');
        Route::delete('/sectors/{id}', [AdminSectorController::class, 'destroy'])->name('admin.sectors.destroy');

        Route::get('/principals', [AdminPrincipalController::class, 'index'])->name('admin.principals');
        Route::redirect('/principals/list', '/admin/principals', 301);
        Route::get('/principals/create', [AdminPrincipalController::class, 'create'])->name('admin.principals.create');
        Route::post('/principals', [AdminPrincipalController::class, 'store'])->name('admin.principals.store');
        Route::post('/principals/bulk-delete', [AdminPrincipalController::class, 'bulkDestroy'])->name('admin.principals.bulk-destroy');
        Route::get('/principals/{id}/edit', [AdminPrincipalController::class, 'edit'])->name('admin.principals.edit');
        Route::match(['post', 'put'], '/principals/{id}', [AdminPrincipalController::class, 'update'])->name('admin.principals.update');
        Route::delete('/principals/{id}', [AdminPrincipalController::class, 'destroy'])->name('admin.principals.destroy');
    });

    // 5. Editorial Content & Articles (Super Admin & Content Writer)
    Route::middleware(['can:manage-posts'])->group(function () {
        Route::get('/posts', [AdminPostController::class, 'index'])->name('admin.posts');
        Route::get('/posts/create', [AdminPostController::class, 'create'])->name('admin.posts.create');
        Route::post('/posts', [AdminPostController::class, 'store'])->name('admin.posts.store');
        Route::post('/posts/bulk-delete', [AdminPostController::class, 'bulkDestroy'])->name('admin.posts.bulk-destroy');
        Route::get('/posts/{slug}/edit', [AdminPostController::class, 'edit'])->name('admin.posts.edit');
        Route::match(['post', 'put'], '/posts/{slug}', [AdminPostController::class, 'update'])->name('admin.posts.update');
        Route::delete('/posts/{slug}', [AdminPostController::class, 'destroy'])->name('admin.posts.destroy');

        // Newsletter subscriber management & sector broadcasts
        Route::get('/newsletter', [AdminNewsletterController::class, 'index'])->name('admin.newsletter.index');
        Route::get('/newsletter/broadcast', [AdminNewsletterController::class, 'createBroadcast'])->name('admin.newsletter.create');
        Route::post('/newsletter/broadcast', [AdminNewsletterController::class, 'sendBroadcast'])->name('admin.newsletter.send');
        Route::get('/newsletter/import/template', [AdminNewsletterController::class, 'downloadTemplate'])->name('admin.newsletter.import.template');
        Route::post('/newsletter/import', [AdminNewsletterController::class, 'import'])->name('admin.newsletter.import');
        Route::patch('/newsletter/subscribers/{id}/toggle', [AdminNewsletterController::class, 'toggleSubscriber'])->name('admin.newsletter.subscribers.toggle');
        Route::delete('/newsletter/subscribers/{id}', [AdminNewsletterController::class, 'destroySubscriber'])->name('admin.newsletter.subscribers.destroy');
        Route::delete('/newsletter/broadcasts/{id}', [AdminNewsletterController::class, 'destroyBroadcast'])->name('admin.newsletter.broadcasts.destroy');

    });

    // 6. Media Asset Uploads (Super Admin, Content Writer & Product Specialist)
    Route::post('/media/upload', [AdminMediaController::class, 'upload'])
        ->middleware('can:manage-media')
        ->name('admin.media.upload');
});

// TEMPORARY: Apply watermark to existing product images (hapus setelah dijalankan!)
Route::get('/_fix-wm-once', function () {
    abort_unless(app()->environment('local') || request('key') === 'prolabios-fix-2026', 403);

    $products = \App\Models\Product::all(['id', 'image', 'gallery_images']);
    $done = 0;
    $skipped = 0;

    $processPath = function (?string $path) use (&$done, &$skipped) {
        if (! $path || ! str_starts_with($path, '/storage/')) {
            $skipped++;
            return;
        }

        $relative = ltrim(str_replace('/storage/', '', $path), '/');
        $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($relative);

        if (\App\Services\System\ImageWatermarkService::applyToFile($fullPath)) {
            $done++;
        } else {
            $skipped++;
        }
    };

    foreach ($products as $product) {
        $processPath($product->image);

        if (is_array($product->gallery_images)) {
            foreach ($product->gallery_images as $galImg) {
                $processPath($galImg);
            }
        }
    }

    return "Selesai! Watermark diterapkan ke {$done} gambar produk, dilewati: {$skipped}. Segera hapus route ini!";
});
