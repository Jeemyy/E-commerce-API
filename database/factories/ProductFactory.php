<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->words(3, true);
        return [
            'name'        => $name,
            'slug'        => Str::slug($name) . '-' . Str::random(5),
            'sku'         => 'SKU-' . strtoupper(Str::random(8)),
            'price'       => fake()->randomFloat(2, 5, 500),
            'stock'       => fake()->numberBetween(0, 200),
            'is_active'   => true,
            'description' => fake()->paragraph(),
        ];
    }
}
