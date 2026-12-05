<div class="card product-card">
    <!-- We must ship. - Taylor Otwell -->
    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
    <h3>{{ $product->name }}</h3>
    <p class="muted">{{ $product->category->name }}</p>
    <p class="price">Rp {{ number_format($product->price, 0, ",", ".") }}</p>
    <p class="muted">Stock: {{ $product->stock }}</p>
    <div class="actions">
        <a class="btn btn-secondary" href="{{ route("products.show", $product) }}">Detail</a>
        @auth
            @if (auth()->user()->isMember())
                <form class="inline" method="POST" action="{{ route("cart.store") }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-success">Add to Cart</button>
                </form>
            @endif
        @endauth
    </div>
</div>
