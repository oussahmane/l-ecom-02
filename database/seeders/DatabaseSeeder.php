<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@store.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        // Categories
        $categories = \App\Models\Category::factory(6)->create();

        // Products with Sizes and Images
        foreach ($categories as $category) {
            $products = \App\Models\Product::factory(rand(3, 8))->create([
                'category_id' => $category->id
            ]);

            foreach ($products as $product) {
                // Determine sizes based on category name
                $sizeRange = ($category->name === 'Footwear' || str_contains($product->name, 'Sneakers') || str_contains($product->name, 'Boots')) 
                    ? ['38', '39', '40', '41', '42', '43', '44', '45']
                    : ['S', 'M', 'L', 'XL', 'XXL'];

                foreach ($sizeRange as $size) {
                    \App\Models\ProductSize::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'stock' => rand(5, 50),
                    ]);
                }

                // Create Placeholder Image record
                \App\Models\ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/placeholder.jpg',
                    'is_primary' => true,
                ]);

                // Create a secondary image
                \App\Models\ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/placeholder.jpg',
                    'is_primary' => false,
                ]);
            }
        }
    }
}
