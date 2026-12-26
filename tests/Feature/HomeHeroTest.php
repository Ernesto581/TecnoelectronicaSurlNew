<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_offers_repair_and_solar_actions(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="#solar"', false);
        $response->assertSee('Quiero paneles solares');
        $response->assertSee('https://wa.me/5350901787', false);
        $response->assertSee('Solicitar reparación');
        $response->assertSee('Enviar por WhatsApp');
    }

    public function test_hero_shows_the_brand_mark(): void
    {
        $this->get('/')->assertOk()->assertSee('te-mark--hero', false);
    }

    public function test_pages_draw_the_logo_as_inline_svg_instead_of_the_heavy_png(): void
    {
        foreach (['/', '/contacto'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('/logo.png', false)
                ->assertSee('class="te-mark', false);
        }
    }
}
