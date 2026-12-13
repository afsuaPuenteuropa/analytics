<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_storefront_pages_render(): void
    {
        $product = Product::query()->firstOrFail();

        $this->get('/')->assertOk();
        $this->get('/products')->assertOk();
        $this->get('/products?q=Beatles&format=LP&sort=price_asc&in_stock=1')->assertOk();
        $this->get('/products/'.$product->slug)->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_authenticated_storefront_pages_render(): void
    {
        $user = User::query()->where('email', 'customer@novastore.test')->firstOrFail();

        $this->actingAs($user);

        $this->get('/dashboard')->assertOk();
        $this->get('/cart')->assertOk();
        $this->get('/orders')->assertOk();
    }

    public function test_catalog_can_search_by_artist_and_filter_by_record_format(): void
    {
        $this->get('/products?q=SFDK')
            ->assertInertia(fn ($page) => $page
                ->component('products/Index')
                ->where('products.data.0.artist', 'SFDK'));

        $this->get('/products?format=LP')
            ->assertInertia(fn ($page) => $page
                ->component('products/Index')
                ->has('products.data', 12)
                ->where('products.total', 20));
    }

    public function test_removed_products_are_archived_when_reseeding_and_not_searchable(): void
    {
        $template = Product::query()->where('slug', 'tubthumper')->firstOrFail();
        foreach (['anarchy' => 'Anarchy', 'placeres' => 'Placeres'] as $slug => $name) {
            $legacyProduct = $template->replicate();
            $legacyProduct->slug = $slug;
            $legacyProduct->name = $name;
            $legacyProduct->sku = 'VINYL-'.strtoupper($slug);
            $legacyProduct->is_active = true;
            $legacyProduct->save();
        }

        $this->seed(ProductSeeder::class);

        foreach (['anarchy', 'placeres'] as $slug) {
            $this->assertDatabaseHas('products', [
                'slug' => $slug,
                'is_active' => false,
            ]);
        }

        $this->get('/products?q=Anarchy')
            ->assertInertia(fn ($page) => $page
                ->component('products/Index')
                ->where('products.total', 0));

        $this->get('/products?q=Placeres')
            ->assertInertia(fn ($page) => $page
                ->component('products/Index')
                ->where('products.total', 0));
    }

    public function test_seeded_products_use_public_cover_links_when_available(): void
    {
        $this->assertDatabaseHas('products', [
            'slug' => '2005',
            'record_label' => 'BOA; SFDK Records',
            'release_year' => 2005,
            'cover_image_url' => 'https://coverartarchive.org/release-group/5687b2a7-fe4b-36fc-bf37-2d511b241d03/front',
        ]);

        $this->assertDatabaseHas('products', [
            'slug' => 'genios',
            'record_label' => 'Avoid Records',
            'release_year' => 1999,
        ]);

        $this->assertDatabaseHas('products', [
            'slug' => 'silencio',
            'record_label' => null,
            'release_year' => 2026,
        ]);

        $this->assertDatabaseMissing('products', [
            'slug' => 'placeres',
        ]);

        $this->assertSame(
            20,
            Product::query()->where('is_active', true)->whereNotNull('release_year')->count(),
        );
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::query()->where('email', 'admin@admin.es')->firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/products')->assertOk();
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/orders')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/analytics')->assertOk();
        $this->get('/admin/exception-logs')->assertOk();
    }

    public function test_cart_checkout_flow(): void
    {
        $user = User::query()->where('email', 'customer@novastore.test')->firstOrFail();
        $product = Product::query()->where('stock', '>', 2)->firstOrFail();

        $this->actingAs($user);

        $this->post('/cart/'.$product->slug, ['quantity' => 2])->assertRedirect();

        $item = $user->cart->fresh()->items()->where('product_id', $product->id)->firstOrFail();
        $this->assertSame(2, $item->quantity);

        $this->get('/cart')->assertOk();
        $this->get('/checkout')->assertOk();

        $response = $this->post('/checkout', [
            'shipping_name' => 'Jamie Customer',
            'shipping_email' => 'customer@novastore.test',
            'shipping_address' => '18 Harbour Street',
            'shipping_city' => 'Bristol',
            'shipping_postal_code' => 'BS1 4QA',
            'shipping_country' => 'United Kingdom',
            'notes' => 'Leave with a neighbour.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
    }
}
