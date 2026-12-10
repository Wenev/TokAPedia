@extends("layouts.app")

@section("title", "Home - TokAPedia")

@section("content")
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
    @error("quantity")
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <h1>Products</h1>

    @if (! empty($lastSearch))
        <p class="text-muted">Last searched: <strong>{{ $lastSearch }}</strong></p>
    @endif

    <form class="input-group mb-3" method="GET" action="{{ route("search") }}">
        <input class="form-control" type="text" name="q" value="{{ old("q") }}" placeholder="Search product name...">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    @error("q")
        <div class="text-danger mb-3">{{ $message }}</div>
    @enderror

    @if ($products->isEmpty())
        <div class="alert alert-info">No product found.</div>
    @else
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach ($products as $product)
                @include("products.card", ["showCart" => true])
            @endforeach
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>
    @endif
@endsection
