<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function validProduct(Category $category, array $overrides = []): array
    {
        return array_merge([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'description' => 'A description',
            'price' => '19.99',
            'stock' => 5,
        ], $overrides);
    }

    public function test_guest_cannot_access_admin_products(): void
    {
        $this->get('/admin/products')->assertRedirect(route('login'));
    }

    public function test_customer_cannot_manage_products(): void
    {
        $customer = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($customer)->get('/admin/products')->assertForbidden();
        $this->actingAs($customer)
            ->post('/admin/products', $this->validProduct($category))
            ->assertForbidden();

        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_create_product(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin())
            ->post('/admin/products', $this->validProduct($category))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Test Product', 'stock' => 5]);
    }

    public function test_product_validation_fails_for_bad_input(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin())
            ->post('/admin/products', $this->validProduct($category, [
                'name' => '',
                'price' => '-5',
                'stock' => 'abc',
            ]))
            ->assertSessionHasErrors(['name', 'price', 'stock']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_update_product(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->put("/admin/products/{$product->id}", $this->validProduct($product->category, [
                'name' => 'Renamed',
            ]))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Renamed']);
    }

    public function test_admin_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/products/{$product->id}")
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_create_category_and_duplicate_is_rejected(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Toys'])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Toys', 'slug' => 'toys']);

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Toys'])
            ->assertSessionHasErrors('name');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/categories/{$product->category_id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $product->category_id]);
    }
}