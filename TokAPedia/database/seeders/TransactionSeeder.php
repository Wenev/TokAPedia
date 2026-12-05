<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $member = User::where("username", "member")->first();
        $products = Product::inRandomOrder()->take(7)->get();

        foreach ($products->take(2) as $product) {
            Cart::create([
                "user_id" => $member->id,
                "product_id" => $product->id,
                "quantity" => 1,
            ]);
        }

        foreach ($products->slice(2)->chunk(2) as $chunk) {
            $transaction = Transaction::create([
                "user_id" => $member->id,
                "shipping_address" => $member->address,
                "total_price" => 0,
            ]);
            $total = 0;

            foreach ($chunk as $product) {
                TransactionDetail::create([
                    "transaction_id" => $transaction->id,
                    "product_id" => $product->id,
                    "product_name" => $product->name,
                    "price" => $product->price,
                    "quantity" => 2,
                ]);
                $total += $product->price * 2;
            }

            $transaction->update(["total_price" => $total]);
        }
    }
}
