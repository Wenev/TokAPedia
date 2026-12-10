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
            "total" => $carts->sum("subtotal"),
        ]);
    }

    public function process(Request $request): RedirectResponse
    {
        $address = trim((string) $request->input("shipping_address"));

        if ($address === "") {
            return back()->withErrors(["shipping_address" => "The shipping address field is required."])->withInput();
        }
        if (strlen($address) > 65535) {
            return back()->withErrors(["shipping_address" => "The shipping address must not exceed 65535 characters."])->withInput();
        }

        return DB::transaction(function () use ($request, $address): RedirectResponse {
            $carts = $request->user()->carts()->lockForUpdate()->get();

            if ($carts->isEmpty()) {
                return redirect()->route("cart.index")->with("error", "Your cart is empty.");
            }

            $products = [];

            foreach ($carts as $cart) {
                $product = Product::lockForUpdate()->find($cart->product_id);

                if ($cart->quantity > $product->stock) {
                    return redirect()->route("cart.index")->with("error", "Not enough stock for {$product->name}.");
                }

                $products[$cart->id] = $product;
            }

            $transaction = Transaction::create([
                "user_id" => $request->user()->id,
                "shipping_address" => $address,
                "total_price" => $carts->sum(fn ($cart) => $products[$cart->id]->price * $cart->quantity),
            ]);

            foreach ($carts as $cart) {
                $product = $products[$cart->id];

                TransactionDetail::create([
                    "transaction_id" => $transaction->id,
                    "product_id" => $product->id,
                    "product_name" => $product->name,
                    "price" => $product->price,
                    "quantity" => $cart->quantity,
                ]);
                $product->decrement("stock", $cart->quantity);
                $cart->delete();
            }

            return redirect()->route("transactions.show", $transaction)->with("success", "Checkout completed.");
        });
    }
}
