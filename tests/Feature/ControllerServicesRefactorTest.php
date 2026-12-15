<?php

namespace Tests\Feature;

use App\Models\Principal;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\Catalog\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ControllerServicesRefactorTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'role' => 'super_admin',
            'is_admin' => true,
        ]);
    }

    public function test_principal_nested_categories_sync_and_blocks_deleting_used_category(): void
    {
        $admin = $this->adminUser();

        // 1. Create principal with nested category & subcategory
        $response = $this->actingAs($admin)->post(route('admin.principals.store'), [
            'name' => 'BioRad Laboratories',
            'address' => 'Hercules, CA',
            'status' => 'online',
            'categories' => [
                [
                    'name' => 'Molecular Biology',
                    'subcategories' => [
                        ['name' => 'PCR Reagents'],
                        ['name' => 'Electrophoresis'],
                    ],
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.principals'));

        $principal = Principal::where('name', 'BioRad Laboratories')->firstOrFail();
        $parentCat = ProductCategory::where('principal_id', $principal->id)->whereNull('parent_id')->firstOrFail();
        $subCats = ProductCategory::where('parent_id', $parentCat->id)->get();

        $this->assertCount(2, $subCats);

        $pcrSub = $subCats->firstWhere('name', 'PCR Reagents');

        // 2. Attach a product using the subcategory
        Product::create([
            'catalog' => 'BR-100',
            'title' => 'Taq Polymerase MasterMix',
            'category' => $parentCat->key,
            'sub_category' => $pcrSub->key,
            'principal_id' => $principal->id,
            'price' => 1500000,
            'stock' => 5,
        ]);

        // 3. Attempt update while removing the used subcategory -> must fail gracefully
        $updateResponse = $this->actingAs($admin)
            ->from(route('admin.principals.edit', $principal->id))
            ->put(route('admin.principals.update', $principal->id), [
                'name' => 'BioRad Laboratories',
                'address' => 'Hercules, CA',
                'status' => 'online',
                'categories' => [
                    [
                        'id' => $parentCat->id,
                        'name' => 'Molecular Biology',
                        'subcategories' => [
                            // PCR Reagents omitted intentionally
                        ],
                    ],
                ],
            ]);

        $updateResponse->assertRedirect(route('admin.principals.edit', $principal->id));
        $updateResponse->assertSessionHas('error');
        $this->assertDatabaseHas('product_categories', ['id' => $pcrSub->id]);
    }

    public function test_cart_service_normalizes_and_merges_legacy_title_keyed_session_entries(): void
    {
        $product = Product::create([
            'catalog' => 'LAB-77',
            'title' => 'Micropipette 100uL',
            'category' => 'lab-equipment',
            'price' => 2500000,
            'stock' => 10,
        ]);

        // Seed legacy session format (title-keyed + duplicate ID-keyed)
        session()->put('cart', [
            'Micropipette 100uL' => [
                'title' => 'Micropipette 100uL',
                'quantity' => 2,
            ],
            (string) $product->id => [
                'id' => $product->id,
                'title' => 'Micropipette 100uL',
                'quantity' => 3,
            ],
        ]);

        $cartService = app(CartService::class);
        $normalized = $cartService->getNormalizedCart();

        $this->assertCount(1, $normalized);
        $this->assertArrayHasKey((string) $product->id, $normalized);
        $this->assertSame(5, $normalized[(string) $product->id]['quantity']);
        $this->assertEquals(12500000.0, $cartService->cartTotal($normalized));
    }

    public function test_admin_can_remove_specific_gallery_image_on_product_update(): void
    {
        $admin = $this->adminUser();

        $product = Product::create([
            'catalog' => 'GAL-01',
            'title' => 'Centrifuge Mini',
            'category' => 'instruments',
            'image' => '/images/placeholder.svg',
            'gallery_images' => [
                '/storage/uploads/img-keep.webp',
                '/storage/uploads/img-remove.webp',
            ],
            'price' => 5000000,
            'stock' => 2,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'catalog' => 'GAL-01',
            'title' => 'Centrifuge Mini',
            'category' => 'instruments',
            'price' => 5000000,
            'stock' => 2,
            'remove_gallery' => ['/storage/uploads/img-remove.webp'],
        ]);

        $response->assertRedirect(route('admin.products'));

        $product->refresh();
        $this->assertSame(['/storage/uploads/img-keep.webp'], $product->gallery_images);
    }
}
