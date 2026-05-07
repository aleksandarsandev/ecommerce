<?php

namespace Database\Factories;

use App\Domain\ProductCatalog\Enums\ProductStatus;
use App\Domain\ProductCatalog\Models\Product;
use App\Domain\ProductCatalog\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $products = [
            'Wireless Headphones', 'Mechanical Keyboard', 'USB-C Hub',
            'Standing Desk Mat', 'Webcam HD 1080p', 'Laptop Stand',
            'Bluetooth Speaker', 'Smart Watch', 'Running Shoes',
            'Yoga Mat', 'Coffee Grinder', 'Desk Lamp LED',
            'Phone Case', 'Screen Protector', 'Portable Charger',
        ];

        return [
            'vendor_id' => Vendor::factory(),
            'name' => fake()->randomElement($products) . ' ' . fake()->bothify('??-###'),
            'description' => fake()->paragraphs(2, true),
            'price' => fake()->randomFloat(2, 9.99, 499.99),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'image_url' => fake()->imageUrl(640, 480, 'product'),
            'status' => ProductStatus::Active->value,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn() => ['stock_quantity' => 0]);
    }

    public function expensive(): static
    {
        return $this->state(fn() => ['price' => fake()->randomFloat(2, 1000, 1999)]);
    }
}
