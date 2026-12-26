<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The store ships closed; these tests cover it when it is switched on.
        config(['app.store_enabled' => true]);
    }

    public function test_category_page_links_products_by_slug_and_the_link_resolves(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_active' => true]);

        $response = $this->get('/tienda/' . $category->slug);

        $response->assertOk();
        $response->assertSee('href="' . route('store.product.show', $product) . '"', false);
        $response->assertDontSee('href="/tienda/producto/' . $product->id . '"', false);

        $this->get(route('store.product.show', $product))->assertOk();
    }

    public function test_mobile_header_exposes_a_cart_link(): void
    {
        $response = $this->get('/tienda');

        $response->assertOk();
        $response->assertSee('aria-label="Carrito"', false);
        $response->assertSee('href="' . route('cart.index') . '"', false);
    }

    public function test_mobile_menu_offers_login_to_guests(): void
    {
        $response = $this->get('/tienda');

        $response->assertOk();
        $response->assertSee('Iniciar sesión');
    }

    public function test_existing_store_page_still_renders(): void
    {
        $this->get('/tienda')->assertOk()->assertSee('Contáctenos');
    }
}
