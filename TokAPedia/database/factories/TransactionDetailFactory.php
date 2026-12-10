<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransactionDetail>
 */
class TransactionDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "transaction_id" => Transaction::factory(),
            "product_id" => Product::factory(),
            "product_name" => fn (array $attributes) => Product::find($attributes["product_id"])->name,
            "price" => fn (array $attributes) => Product::find($attributes["product_id"])->price,
            "quantity" => fake()->numberBetween(1, 3),
        ];
    }
}
