<?php

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting asset propagation...\n";

$mapping = [
    'Footwear' => 'products/premium_boot.png',
    'Outerwear' => 'products/premium_jacket.png',
    'Essentials' => 'products/premium_shirt.png',
    'Bottoms' => 'products/premium_joggers.png',
    'Streetwear' => 'products/premium_hoodie.png',
    'Accessories' => 'products/premium_watch.png',
];

foreach ($mapping as $categoryName => $imagePath) {
    $category = Category::where('name', $categoryName)->first();
    if ($category) {
        echo "Updating Category: {$categoryName}\n";
        $category->update(['image_path' => $imagePath]);
        
        $products = Product::where('category_id', $category->id)->get();
        foreach ($products as $product) {
            echo "  Updating Product: {$product->name}\n";
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                ['image_path' => $imagePath]
            );
        }
    }
}

echo "Asset propagation complete.\n";
