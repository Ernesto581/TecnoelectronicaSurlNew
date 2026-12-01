<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedesignPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_sublimation_has_its_own_page_with_a_whatsapp_quote(): void
    {
        $response = $this->get('/sublimacion');

        $response->assertOk();
        $response->assertSee('Tu logo o tu foto, en tazas, termos y más.');
        $response->assertSee('https://wa.me/5350994365?text=', false);
        $response->assertSee('Cotizar por WhatsApp');
    }

    public function test_home_presents_the_three_businesses_and_links_to_their_pages(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeInOrder(['Reparamos.', 'Vendemos.', 'Sublimamos.']);
        $response->assertSee('href="' . route('store.index') . '"', false);
        $response->assertSee('href="' . route('sublimation') . '"', false);
        $response->assertSee('id="reparaciones"', false);
    }

    public function test_home_repair_ticket_builds_a_whatsapp_message(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Orden de servicio');
        $response->assertSee('Enviar por WhatsApp');
        $response->assertSee('repairTicket(', false);
    }

    public function test_home_shows_the_logo_reveal_intro(): void
    {
        $this->get('/')->assertOk()->assertSee('te-intro', false);
    }

    public function test_intro_plays_on_every_load_without_a_replay_button(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('te-intro-seen', false);
        $response->assertDontSee('te-intro-skip', false);
        $response->assertDontSee('Repetir intro');
    }

    public function test_header_links_to_every_business_page(): void
    {
        $response = $this->get('/tienda');

        $response->assertOk();
        $response->assertSee('href="' . route('sublimation') . '"', false);
        $response->assertSee('href="' . url('/') . '#reparaciones"', false);
    }

    public function test_store_page_uses_the_new_design_and_keeps_the_catalog(): void
    {
        $category = Category::factory()->create(['name' => 'Línea blanca']);
        $product = Product::factory()->for($category)->create(['is_active' => true, 'name' => 'Lavadora de prueba']);

        $response = $this->get('/tienda');

        $response->assertOk();
        $response->assertSee('Equipos nuevos para tu casa');
        $response->assertSee('Lavadora de prueba');
        $response->assertSee('catalog(', false);
    }

    public function test_store_search_query_cannot_break_out_of_the_catalog_script(): void
    {
        $payload = 'x"); alert(1); ("';

        $response = $this->get('/tienda?q=' . urlencode($payload));

        $response->assertOk();
        $response->assertDontSee('"x&quot;); alert(1); (&quot;"', false);
        $response->assertDontSee('"x"); alert(1); (""', false);
    }

    public function test_product_page_uses_the_new_design_and_offers_a_whatsapp_question(): void
    {
        $category = Category::factory()->create(['name' => 'Climatización']);
        $product = Product::factory()->for($category)->create(['is_active' => true, 'name' => 'Split 12000 BTU']);

        $response = $this->get(route('store.product.show', $product));

        $response->assertOk();
        $response->assertSee('aria-label="Ruta de navegación"', false);
        $response->assertSee('href="' . route('store.category.show', $category) . '"', false);
        $response->assertSee('Preguntar por WhatsApp');
        $response->assertSee('https://wa.me/5350994365?text=' . rawurlencode('Hola, quiero preguntar por este producto: Split 12000 BTU'), false);
        $response->assertSee('Inicia sesión para comprar');
    }

    public function test_sitemap_lists_the_sublimation_page(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('/sublimacion', false);
    }
}
