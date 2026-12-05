<?php

namespace Database\Factories;

use App\Models\Category;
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
        return [
            "category_id" => Category::factory(),
            "name" => fake()->words(3, true),
            "description" => fake()->paragraph(),
            "price" => fake()->numberBetween(10, 2000) * 1000,
            "stock" => fake()->numberBetween(1, 100),
            "image" => fake()->randomElement([
                "images/products/kid-a.png",
                "images/products/ok-computer.png",
                "images/products/iphone-16e.jpg",
                "images/products/iphone-duo.jpg",
                "images/products/indomie.jpg",
            ]),
        ];
    }
}
