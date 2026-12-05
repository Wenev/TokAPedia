<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $carts = $request->user()->carts()->with("product")->get();

        if ($carts->isEmpty()) {
            return redirect()->route("cart.index")->with("error", "Your cart is empty.");
        }

        return view("checkout.show", [
            "carts" => $carts,
            "total" => $carts->sum(fn ($cart) => $cart->product->price * $cart->quantity),
        ]);
    }

    public function process(Request $request): RedirectResponse
    {
        $carts = $request->user()->carts()->with("product")->get();
        $address = trim((string) $request->input("shipping_address"));

        if ($carts->isEmpty()) {
            return redirect()->route("cart.index")->with("error", "Your cart is empty.");
        }
        if ($address === "") {
            return back()->withErrors(["shipping_address" => "The shipping address is required."])->withInput();
        }

        $lacking = null;

        $transaction = DB::transaction(function () use ($request, $carts, $address, &$lacking) {
            foreach ($carts as $cart) {
                $product = Product::lockForUpdate()->find($cart->product_id);

                if ($cart->quantity > $product->stock) {
                    $lacking = $product->name;

                    return null;
                }
            }

            $transaction = Transaction::create([
                "user_id" => $request->user()->id,
                "shipping_address" => $address,
                "total_price" => $carts->sum(fn ($cart) => $cart->product->price * $cart->quantity),
            ]);

            foreach ($carts as $cart) {
                TransactionDetail::create([
                    "transaction_id" => $transaction->id,
                    "product_id" => $cart->product_id,
                    "product_name" => $cart->product->name,
                    "price" => $cart->product->price,
                    "quantity" => $cart->quantity,
                ]);
                $cart->product->decrement("stock", $cart->quantity);
                $cart->delete();
            }

            return $transaction;
        });

        if ($transaction === null) {
            return redirect()->route("cart.index")->with("error", "Not enough stock for {$lacking}.");
        }

        return redirect()->route("transactions.show", $transaction)->with("success", "Checkout completed.");
    }
}
