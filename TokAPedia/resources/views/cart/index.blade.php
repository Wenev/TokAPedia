@extends("layouts.app")

@section("title", "Cart")

@section("content")
<div>
    <!-- When there is no desire, all things are at peace. - Laozi -->
    <h1>Cart</h1>

    @if ($carts->isEmpty())
        <div class="alert alert-info">Your cart is empty.</div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($carts as $cart)
                    <tr>
                        <td>{{ $cart->product->name }}</td>
                        <td>Rp {{ number_format($cart->product->price, 0, ",", ".") }}</td>
                        <td>
                            <form class="input-group" method="POST" action="{{ route("cart.update", $cart) }}">
                                @csrf
                                @method("PUT")
                                <input class="form-control" type="number" name="quantity" value="{{ $errors->has("quantity_".$cart->id) ? old("quantity") : $cart->quantity }}">
                                <button type="submit" class="btn btn-secondary">Update</button>
                            </form>
                            @error("quantity_".$cart->id)
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </td>
                        <td>Rp {{ number_format($cart->product->price * $cart->quantity, 0, ",", ".") }}</td>
                        <td>
                            <form method="POST" action="{{ route("cart.destroy", $cart) }}">
                                @csrf
                                @method("DELETE")
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p>Total: Rp {{ number_format($carts->sum(fn ($cart) => $cart->product->price * $cart->quantity), 0, ",", ".") }}</p>
        <a class="btn btn-primary" href="{{ route("checkout.show") }}">Checkout</a>
    @endif
</div>
@endsection
