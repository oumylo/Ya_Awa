<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $data = json_decode(File::get(base_path('database/data/demon.js')), true);

           foreach ($data['categories'] as $category) {
            Category::create([
                'id' => (int) $category['id'],
                'name' => $category['name'],
                'color' => $category['color'],
                'image' => $category['image'],
            ]);
        }

        foreach ($data['products'] as $product) {
            Product::create([
                'id' => (int) $product['id'],
                'category_id' => (int) $product['categoryId'],
                'name' => $product['name'],
                'price' => $product['price'],
                'sale_price' => $product['salePrice'],
                'stock' => $product['stock'],
                'unit' => $product['unit'],
                'origin' => $product['origin'],
                'description' => $product['description'],
                'image' => $product['image'],
                'active' => $product['active'],
                'featured' => $product['featured'],
            ]);
         }

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

    }
}
