<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_empty_product_state(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada data produk');
    }
}
