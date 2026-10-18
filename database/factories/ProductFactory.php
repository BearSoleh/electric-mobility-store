<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return ['category_id' => Category::factory(), 'name' => 'DEMO '.fake()->words(3, true), 'slug' => fake()->unique()->slug(4), 'sku' => fake()->unique()->bothify('DEMO-######'), 'description' => 'Synthetic product for isolated testing.', 'price' => '1200.00', 'stock_quantity' => 3, 'is_active' => true, 'is_featured' => false, 'is_demo' => true];
    }
}
