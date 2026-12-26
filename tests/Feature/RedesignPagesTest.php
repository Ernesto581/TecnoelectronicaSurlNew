<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedesignPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_presents_repairs_and_solar_and_sells_nothing(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeInOrder(['Reparamos.', 'Instalamos.']);
        $response->assertSeeInOrder(['id="reparaciones"', 'id="solar"'], false);
        $response->assertDontSee('Pedir precio');
        $response->assertSee('mailto:tecnoelectronicasurl@gmail.com', false);
        $response->assertSee('Paneles solares, llave en mano.');
    }

    public function test_every_public_page_shows_only_the_current_phone_number(): void
    {
        foreach (['/', '/contacto', '/servicios', '/quienes-somos', '/politica-de-devoluciones', '/plazos-de-entrega'] as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('5350901787', false);
            foreach (['5350994365', '50994365', '5099 4365', '5350927120', '50927120', '5092 7120'] as $old) {
                $response->assertDontSee($old, false);
            }
        }
    }

    public function test_store_is_closed_by_default_and_old_links_go_home(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_active' => true]);

        foreach (['/tienda', '/tienda/' . $category->slug, route('store.product.show', $product), '/servicio-domicilio', '/cart'] as $path) {
            $this->get($path)->assertRedirect('/');
        }
        $this->get('/sublimacion')->assertRedirect('/');
        $this->post(route('cart.add', $product))->assertNotFound();

        $this->get('/')->assertDontSee('aria-label="Carrito"', false)->assertDontSee('/tienda', false);
    }

    public function test_home_repair_ticket_builds_a_whatsapp_message(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Orden de servicio');
        $response->assertSee('Enviar por WhatsApp');
        $response->assertSee('repairTicket(', false);
        $response->assertSee('Impresora Epson EcoTank');
        $response->assertSee('Hola, quiero reparar mi PC: no enciende.');
        foreach (['eléfono', 'elevisor', 'aptop'] as $removed) {
            $response->assertDontSee($removed);
        }
    }

    public function test_home_shows_the_logo_reveal_intro(): void
    {
        $this->get('/')->assertOk()->assertSee('te-intro', false);
    }

    public function test_intro_is_skipped_only_when_arriving_from_another_page_of_the_site(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        // The decision runs in the browser: reloads and external arrivals play it, internal navigation and back/forward skip it.
        $response->assertSee("performance.getEntriesByType('navigation')", false);
        $response->assertSee('document.referrer', false);
        $response->assertSee("classList.add('te-intro-skip')", false);
        $response->assertDontSee('te-intro-seen', false);
        $response->assertDontSee('Repetir intro');
    }

    public function test_repair_call_to_action_focuses_the_ticket(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="#orden"', false);
        $response->assertSee('function focusRepairTicket', false);
    }

    public function test_header_links_to_each_section(): void
    {
        $response = $this->get('/contacto');

        $response->assertOk();
        foreach (['#reparaciones', '#solar'] as $anchor) {
            $response->assertSee('href="' . url('/') . $anchor . '"', false);
        }
    }

    public function test_store_page_uses_the_new_design_and_keeps_the_catalog(): void
    {
        config(['app.store_enabled' => true]);
        $category = Category::factory()->create(['name' => 'Línea blanca']);
        $product = Product::factory()->for($category)->create(['is_active' => true, 'name' => 'Lavadora de prueba']);

        $response = $this->get('/tienda');

        $response->assertOk();
        $response->assertSee('Equipos nuevos para tu casa');
        $response->assertSee('Lavadora de prueba');
        $response->assertSee('catalog(', false);
    }

    public function test_store_filters_live_in_a_side_panel_with_stock_and_offer_filters(): void
    {
        config(['app.store_enabled' => true]);
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['is_active' => true, 'stock' => 7]);

        $response = $this->get('/tienda');

        $response->assertOk();
        $response->assertSee('aria-label="Búsqueda y filtros"', false);
        $response->assertSee('Disponibles ahora');
        $response->assertSee('En oferta');
        $response->assertSee('Limpiar todo');
        $response->assertSee('"stock":7', false);
    }

    public function test_store_search_query_cannot_break_out_of_the_catalog_script(): void
    {
        config(['app.store_enabled' => true]);
        $payload = 'x"); alert(1); ("';

        $response = $this->get('/tienda?q=' . urlencode($payload));

        $response->assertOk();
        $response->assertDontSee('"x&quot;); alert(1); (&quot;"', false);
        $response->assertDontSee('"x"); alert(1); (""', false);
    }

    public function test_product_page_uses_the_new_design_and_offers_a_whatsapp_question(): void
    {
        config(['app.store_enabled' => true]);
        $category = Category::factory()->create(['name' => 'Climatización']);
        $product = Product::factory()->for($category)->create(['is_active' => true, 'name' => 'Split 12000 BTU']);

        $response = $this->get(route('store.product.show', $product));

        $response->assertOk();
        $response->assertSee('aria-label="Ruta de navegación"', false);
        $response->assertSee('href="' . route('store.category.show', $category) . '"', false);
        $response->assertSee('Preguntar por WhatsApp');
        $response->assertSee('https://wa.me/5350901787?text=' . rawurlencode('Hola, quiero preguntar por este producto: Split 12000 BTU'), false);
        $response->assertSee('Inicia sesión para comprar');
    }

    public function test_sitemap_leaves_out_the_closed_pages(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        foreach (['/tienda', '/sublimacion', '/servicio-domicilio'] as $path) {
            $response->assertDontSee($path . '<', false);
        }
    }
}
