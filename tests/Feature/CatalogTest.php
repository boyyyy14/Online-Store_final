<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_product_list(): void
    {
        $product = Product::factory()->create(['name' => 'Blue Widget']);

        $this->get('/products')
            ->assertOk()
            ->assertSee('Blue Widget')
            ->assertSee($product->category->name);
    }

    public function test_guest_can_view_product_detail(): void
    {
        $product = Product::factory()->create(['name' => 'Red Gadget']);

        $this->get("/products/{$product->id}")
            ->assertOk()
            ->assertSee('Red Gadget');
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/products/9999')->assertNotFound();
    }

    public function test_product_name_is_escaped(): void
    {
        Product::factory()->create(['name' => '<script>alert(1)</script>']);

        $this->get('/products')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }
}