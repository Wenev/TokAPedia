@extends("layouts.app")

@section("title", "Checkout")

@section("content")
<div>
    <!-- Well begun is half done. - Aristotle -->
    <h1>Checkout</h1>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($carts as $cart)
                <tr>
                    <td>{{ $cart->product->name }}</td>
                    <td>Rp {{ number_format($cart->product->price, 0, ",", ".") }}</td>
                    <td>{{ $cart->quantity }}</td>
                    <td>Rp {{ number_format($cart->product->price * $cart->quantity, 0, ",", ".") }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="price">Total: Rp {{ number_format($total, 0, ",", ".") }}</p>

    <form class="card stack" method="POST" action="{{ route("checkout.process") }}">
        @csrf
        <label for="shipping_address">Shipping Address</label>
        <textarea id="shipping_address" name="shipping_address" rows="3">{{ old("shipping_address", auth()->user()->address) }}</textarea>
        @error("shipping_address")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <div class="actions">
            <button type="submit" class="btn btn-success">Process Checkout</button>
            <a class="btn btn-secondary" href="{{ route("cart.index") }}">Back to Cart</a>
        </div>
    </form>
</div>
@endsection
