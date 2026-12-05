@extends("layouts.app")

@section("title", "Checkout")

@section("content")
<div>
    <!-- Well begun is half done. - Aristotle -->
    <h1>Checkout</h1>

    <table class="table">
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

    <p>Total: Rp {{ number_format($total, 0, ",", ".") }}</p>

    <form method="POST" action="{{ route("checkout.process") }}">
        @csrf
        <label class="form-label" for="shipping_address">Shipping Address</label>
        <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3">{{ old("shipping_address", auth()->user()->address) }}</textarea>
        @error("shipping_address")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-3">Process Checkout</button>
        <a class="btn btn-secondary mt-3" href="{{ route("cart.index") }}">Back to Cart</a>
    </form>
</div>
@endsection
