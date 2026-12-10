@extends("layouts.app")

@section("title", $product->name)

@section("content")
<div>
    <!-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison -->
    @error("quantity")
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="row">
        <div class="col-md-6">
            <img class="img-fluid" src="{{ asset($product->image) }}" alt="{{ $product->name }}">
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p>{{ $product->category->name }}</p>
            <p><x-price :amount="$product->price" /></p>
            <p>Stock: {{ $product->stock }}</p>
            <p>{{ $product->description }}</p>

            @guest
                <a class="btn btn-primary" href="{{ route("login") }}">Login to Buy</a>
            @endguest
            @auth
                @if (auth()->user()->isMember())
                    <form method="POST" action="{{ route("cart.store") }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label class="form-label" for="quantity">Quantity</label>
                        <div class="input-group">
                            <input class="form-control" type="number" id="quantity" name="quantity" value="{{ old("quantity", 1) }}">
                            <button type="submit" class="btn btn-primary">Add to Cart</button>
                        </div>
                    </form>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
