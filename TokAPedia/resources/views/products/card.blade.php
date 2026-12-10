<div class="col">
    <div class="card h-100">
        <!-- We must ship. - Taylor Otwell -->
        <img class="card-img-top" src="{{ asset($product->image) }}" alt="{{ $product->name }}">
        <div class="card-body">
            <h5 class="card-title">{{ $product->name }}</h5>
            <p class="card-text">{{ $product->category->name }}</p>
            <p class="card-text">Rp {{ number_format($product->price, 0, ",", ".") }}</p>
            <p class="card-text">Stock: {{ $product->stock }}</p>
            <div class="d-grid gap-2">
                <a class="btn btn-secondary" href="{{ route("products.show", $product) }}">Detail</a>
                @auth
                    @if (($showCart ?? false) && auth()->user()->isMember())
                        <form method="POST" action="{{ route("cart.store") }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
