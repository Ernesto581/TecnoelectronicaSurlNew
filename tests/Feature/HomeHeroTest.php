<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_presents_store_and_repair_as_equal_actions(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="' . route('store.index') . '"', false);
        $response->assertSee('Ver la tienda');
        $response->assertSee('https://wa.me/5350994365', false);
        $response->assertSee('Solicitar reparación');
        $response->assertSee('Enviar por WhatsApp');
    }

    public function test_hero_shows_the_brand_mark(): void
    {
        $this->get('/')->assertOk()->assertSee('te-mark--hero', false);
    }

    public function test_pages_draw_the_logo_as_inline_svg_instead_of_the_heavy_png(): void
    {
        foreach (['/', '/tienda'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('/logo.png', false)
                ->assertSee('class="te-mark', false);
        }
    }
}
