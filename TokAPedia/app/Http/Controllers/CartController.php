<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $carts = $request->user()->carts()->with("product")->get();

        return view("cart.index", ["carts" => $carts]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::find($request->input("product_id"));

        if ($product === null) {
            return back()->withErrors(["quantity" => "The product was not found."]);
        }

        $input = trim((string) $request->input("quantity"));
        $quantity = $input === "" ? 1 : filter_var($input, FILTER_VALIDATE_INT);

        if ($quantity === false || $quantity < 1) {
            return back()->withErrors(["quantity" => "The quantity must be a whole number of at least 1."])->withInput();
        }

        $cart = Cart::where("user_id", $request->user()->id)->where("product_id", $product->id)->first();
        $total = $quantity + ($cart === null ? 0 : $cart->quantity);

        if ($total > $product->stock) {
            return back()->withErrors(["quantity" => "The quantity must not exceed the stock ({$product->stock})."])->withInput();
        }

        if ($cart === null) {
            Cart::create([
                "user_id" => $request->user()->id,
                "product_id" => $product->id,
                "quantity" => $quantity,
            ]);
        } else {
            $cart->update(["quantity" => $total]);
        }

        return redirect()->route("cart.index")->with("success", "Product added to cart.");
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);

        $quantity = filter_var($request->input("quantity"), FILTER_VALIDATE_INT);

        if ($quantity === false || $quantity < 1) {
            return back()->withErrors(["quantity_{$cart->id}" => "The quantity must be a whole number of at least 1."]);
        }
        if ($quantity > $cart->product->stock) {
            return back()->withErrors(["quantity_{$cart->id}" => "The quantity must not exceed the stock ({$cart->product->stock})."]);
        }

        $cart->update(["quantity" => $quantity]);

        return redirect()->route("cart.index")->with("success", "Cart updated.");
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 404);

        $cart->delete();

        return redirect()->route("cart.index")->with("success", "Product removed from cart.");
    }
}
