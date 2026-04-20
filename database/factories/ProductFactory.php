<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $prefix = ['Elite', 'Urban', 'Signature', 'Vibe', 'Core', 'Luxe', 'Essence', 'Aero'];
        $type = ['Hoodie', 'T-Shirt', 'Sneakers', 'Joggers', 'Jacket', 'Slim Jeans', 'Boots', 'Oversized Tee'];
        $name = $this->faker->randomElement($prefix) . ' ' . $this->faker->randomElement($type);
        
        $price = $this->faker->randomFloat(2, 45, 180);
        $onSale = $this->faker->boolean(25);
        $salePrice = $onSale ? $price * 0.8 : null;

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'description' => $this->faker->paragraphs(2, true),
            'price' => $price,
            'sale_price' => $salePrice,
            'stock' => $this->faker->numberBetween(10, 100),
            'gender' => $this->faker->randomElement(['male', 'female', 'unisex']),
            'age_group' => $this->faker->randomElement(['adult', 'kid', 'baby']),
            'is_featured' => $this->faker->boolean(20),
            'is_active' => true,
        ];
    }
}
