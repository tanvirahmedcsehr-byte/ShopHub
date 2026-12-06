<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->numberBetween(80, 8000);

        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'description' => fake()->paragraph(),
            'price' => $price,
            'compare_price' => null,
            'stock' => fake()->numberBetween(12, 80),
            'is_active' => true,
        ];
    }

    public function onSale(): static
    {
        return $this->state(function (array $attributes) {
            $price = (float) $attributes['price'];

            return [
                'compare_price' => round($price * 1.2, 2),
            ];
        });
    }

    public function lowStock(): static
    {
        return $this->state(fn () => ['stock' => 3]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock' => 0]);
    }
}
