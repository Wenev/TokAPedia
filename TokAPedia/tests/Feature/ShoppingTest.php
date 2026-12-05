<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_added_to_cart(): void
    {
        $member = User::factory()->create();
        $product = Product::factory()->create(["stock" => 5]);

        $response = $this->actingAs($member)->post(route("cart.store"), ["product_id" => $product->id, "quantity" => 2]);

        $response->assertRedirect(route("cart.index"));
        $this->assertDatabaseHas("carts", ["user_id" => $member->id, "product_id" => $product->id, "quantity" => 2]);
    }

    public function test_quantity_must_be_between_one_and_stock(): void
    {
        $member = User::factory()->create();
        $product = Product::factory()->create(["stock" => 5]);

        $this->actingAs($member)->post(route("cart.store"), ["product_id" => $product->id, "quantity" => 0])->assertSessionHasErrors("quantity");
        $this->actingAs($member)->post(route("cart.store"), ["product_id" => $product->id, "quantity" => 6])->assertSessionHasErrors("quantity");
        $this->assertDatabaseCount("carts", 0);
    }

    public function test_empty_quantity_defaults_to_one(): void
    {
        $member = User::factory()->create();
        $product = Product::factory()->create(["stock" => 5]);

        $response = $this->actingAs($member)->post(route("cart.store"), ["product_id" => $product->id, "quantity" => ""]);

        $response->assertRedirect(route("cart.index"));
        $this->assertDatabaseHas("carts", ["user_id" => $member->id, "product_id" => $product->id, "quantity" => 1]);
    }

    public function test_non_numeric_quantity_is_rejected(): void
    {
        $member = User::factory()->create();
        $product = Product::factory()->create(["stock" => 5]);

        $this->actingAs($member)->post(route("cart.store"), ["product_id" => $product->id, "quantity" => "abc"])->assertSessionHasErrors("quantity");
        $this->assertDatabaseCount("carts", 0);
    }

    public function test_adding_the_same_product_merges_and_respects_stock(): void
    {
        $member = User::factory()->create();
        $product = Product::factory()->create(["stock" => 5]);
        Cart::factory()->create(["user_id" => $member->id, "product_id" => $product->id, "quantity" => 3]);

        $this->actingAs($member)->post(route("cart.store"), ["product_id" => $product->id, "quantity" => 3])->assertSessionHasErrors("quantity");
        $this->actingAs($member)->post(route("cart.store"), ["product_id" => $product->id, "quantity" => 2]);

        $this->assertDatabaseHas("carts", ["product_id" => $product->id, "quantity" => 5]);
    }

    public function test_cart_quantity_can_be_updated_and_deleted(): void
    {
        $member = User::factory()->create();
        $product = Product::factory()->create(["stock" => 5]);
        $cart = Cart::factory()->create(["user_id" => $member->id, "product_id" => $product->id, "quantity" => 1]);

        $this->actingAs($member)->put(route("cart.update", $cart), ["quantity" => 9])->assertSessionHasErrors("quantity_{$cart->id}");
        $this->actingAs($member)->put(route("cart.update", $cart), ["quantity" => 4]);
        $this->assertDatabaseHas("carts", ["id" => $cart->id, "quantity" => 4]);

        $this->actingAs($member)->delete(route("cart.destroy", $cart));
        $this->assertDatabaseMissing("carts", ["id" => $cart->id]);
    }

    public function test_another_members_cart_cannot_be_changed(): void
    {
        $member = User::factory()->create();
        $cart = Cart::factory()->create();

        $this->actingAs($member)->delete(route("cart.destroy", $cart))->assertStatus(404);
        $this->assertDatabaseHas("carts", ["id" => $cart->id]);
    }

    public function test_checkout_creates_transaction_and_reduces_stock(): void
    {
        $member = User::factory()->create();
        $first = Product::factory()->create(["price" => 10000, "stock" => 10]);
        $second = Product::factory()->create(["price" => 2500, "stock" => 4]);
        Cart::factory()->create(["user_id" => $member->id, "product_id" => $first->id, "quantity" => 2]);
        Cart::factory()->create(["user_id" => $member->id, "product_id" => $second->id, "quantity" => 4]);

        $response = $this->actingAs($member)->post(route("checkout.process"), ["shipping_address" => "Jl. Test 1"]);

        $transaction = Transaction::first();
        $response->assertRedirect(route("transactions.show", $transaction));
        $this->assertSame(30000, $transaction->total_price);
        $this->assertSame("Jl. Test 1", $transaction->shipping_address);
        $this->assertDatabaseHas("transaction_details", ["transaction_id" => $transaction->id, "product_name" => $first->name, "quantity" => 2]);
        $this->assertDatabaseHas("products", ["id" => $first->id, "stock" => 8]);
        $this->assertDatabaseHas("products", ["id" => $second->id, "stock" => 0]);
        $this->assertDatabaseCount("carts", 0);
    }

    public function test_checkout_aborts_when_stock_is_no_longer_enough(): void
    {
        $member = User::factory()->create();
        $first = Product::factory()->create(["stock" => 10]);
        $second = Product::factory()->create(["name" => "Scarce Item", "stock" => 5]);
        Cart::factory()->create(["user_id" => $member->id, "product_id" => $first->id, "quantity" => 2]);
        Cart::factory()->create(["user_id" => $member->id, "product_id" => $second->id, "quantity" => 4]);
        $second->update(["stock" => 1]);

        $response = $this->actingAs($member)->post(route("checkout.process"), ["shipping_address" => "Jl. Test 1"]);

        $response->assertRedirect(route("cart.index"))->assertSessionHas("error", "Not enough stock for Scarce Item.");
        $this->assertDatabaseCount("transactions", 0);
        $this->assertDatabaseCount("carts", 2);
        $this->assertDatabaseHas("products", ["id" => $first->id, "stock" => 10]);
        $this->assertDatabaseHas("products", ["id" => $second->id, "stock" => 1]);
    }

    public function test_receipt_links_to_history_and_home(): void
    {
        $member = User::factory()->create();
        $transaction = Transaction::factory()->create(["user_id" => $member->id]);

        $this->actingAs($member)->get(route("transactions.show", $transaction))
            ->assertSee("View History")
            ->assertSee(route("transactions.index"))
            ->assertSee("Back to Home")
            ->assertSee(route("home"))
            ->assertDontSee("Back to History");
    }

    public function test_checkout_requires_a_shipping_address(): void
    {
        $member = User::factory()->create();
        Cart::factory()->create(["user_id" => $member->id]);

        $this->actingAs($member)->post(route("checkout.process"), ["shipping_address" => ""])->assertSessionHasErrors("shipping_address");
        $this->assertDatabaseCount("transactions", 0);
    }

    public function test_history_only_shows_own_transactions(): void
    {
        $member = User::factory()->create();
        $own = Transaction::factory()->create(["user_id" => $member->id]);
        $other = Transaction::factory()->create();

        $this->actingAs($member)->get(route("transactions.index"))->assertSee("Rp");
        $this->actingAs($member)->get(route("transactions.show", $own))->assertStatus(200);
        $this->actingAs($member)->get(route("transactions.show", $other))->assertStatus(404);
    }

    public function test_empty_history_shows_message(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)->get(route("transactions.index"))->assertSee("You have no transactions yet.");
    }
}
