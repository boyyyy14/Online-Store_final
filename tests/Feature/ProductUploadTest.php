<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductUploadTest extends TestCase
{
    use RefreshDatabase;

    private function payload(Category $category, array $extra = []): array
    {
        return array_merge([
            'category_id' => $category->id,
            'name' => 'Upload Test',
            'price' => '10.00',
            'stock' => 3,
        ], $extra);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_upload_image_with_generated_name(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();

        $this->actingAs($this->admin())->post('/admin/products', $this->payload($category, [
            'image' => UploadedFile::fake()->image('my-photo.jpg', 600, 400),
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertNotNull($product->image_path);
        $this->assertStringNotContainsString('my-photo', $product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_php_file_is_rejected(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();

        $this->actingAs($this->admin())->post('/admin/products', $this->payload($category, [
            'image' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
        ]))->assertSessionHasErrors('image');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_oversized_image_is_rejected(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();

        $this->actingAs($this->admin())->post('/admin/products', $this->payload($category, [
            'image' => UploadedFile::fake()->image('big.jpg')->size(3000),
        ]))->assertSessionHasErrors('image');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_replacing_image_deletes_the_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/old.jpg', 'x');
        $product = Product::factory()->create(['image_path' => 'products/old.jpg']);

        $this->actingAs($this->admin())->put("/admin/products/{$product->id}", $this->payload($product->category, [
            'image' => UploadedFile::fake()->image('new.png'),
        ]))->assertRedirect();

        Storage::disk('public')->assertMissing('products/old.jpg');
        $this->assertNotSame('products/old.jpg', $product->fresh()->image_path);
    }
}