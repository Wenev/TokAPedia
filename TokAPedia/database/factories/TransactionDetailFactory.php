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
        $product = Product::factory()->create();

        return [
            "transaction_id" => Transaction::factory(),
            "product_id" => $product->id,
            "product_name" => $product->name,
            "price" => $product->price,
            "quantity" => fake()->numberBetween(1, 3),
        ];
    }
}
