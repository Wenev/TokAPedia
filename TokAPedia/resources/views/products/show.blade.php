@extends("layouts.app")

@section("title", $product->name)

@section("content")
<div>
    <!-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison -->
    <div class="detail card">
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
        <div>
            <h1>{{ $product->name }}</h1>
            <p class="muted">{{ $product->category->name }}</p>
            <p class="price">Rp {{ number_format($product->price, 0, ",", ".") }}</p>
            <p class="muted">Stock: {{ $product->stock }}</p>
            <p>{{ $product->description }}</p>

            @guest
                <a class="btn" href="{{ route("login") }}">Login to Buy</a>
            @endguest
            @auth
                @if (auth()->user()->isMember())
                    <form class="stack" method="POST" action="{{ route("cart.store") }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old("quantity", 1) }}">
                        <div class="actions">
                            <button type="submit" class="btn btn-success">Add to Cart</button>
                        </div>
                    </form>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
