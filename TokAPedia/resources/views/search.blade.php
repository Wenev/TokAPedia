@extends("layouts.app")

@section("title", "Search")

@section("content")
<div>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
    <h1>Search</h1>

    <form class="input-group mb-3" method="GET" action="{{ route("search") }}">
        <input class="form-control" type="text" name="q" value="{{ $q }}" placeholder="Search product name...">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    @error("q")
        <div class="text-danger mb-3">{{ $message }}</div>
    @enderror

    @if ($products !== null)
        @if ($products->isEmpty())
            <div class="alert alert-info">No product found.</div>
        @else
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-3">
                @foreach ($products as $product)
                    @include("products.card")
                @endforeach
            </div>

            <div class="mt-3">{{ $products->links() }}</div>
        @endif
    @endif
</div>
@endsection
