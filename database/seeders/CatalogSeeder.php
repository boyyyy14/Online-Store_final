<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Electronics', 'Books', 'Clothing', 'Home & Kitchen', 'Sports'];

        foreach ($names as $name) {
            $category = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);

            Product::factory()->count(8)->create(['category_id' => $category->id]);
        }
    }
}