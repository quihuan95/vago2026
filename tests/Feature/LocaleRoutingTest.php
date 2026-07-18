<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleRoutingTest extends TestCase
{
    public function test_root_redirects_to_default_locale(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/vi');
    }

    public function test_english_home_renders(): void
    {
        $response = $this->get('/en');

        $response->assertOk();
        $response->assertSee('VAGO 2026', false);
    }

    public function test_vietnamese_home_renders(): void
    {
        $response = $this->get('/vi');

        $response->assertOk();
        $response->assertSee('VAGO 2026', false);
    }

    public function test_invalid_locale_returns_404(): void
    {
        $this->get('/fr')->assertNotFound();
    }

    public function test_register_page_ok(): void
    {
        $this->get('/en/register')->assertOk();
    }
}
