@extends('layouts.app')

@section('title', 'Home - TokAPedia')

@section('content')
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
    <h1>Products</h1>

    @if (! empty($lastSearch))
        <p class="muted">Last searched: <strong>{{ $lastSearch }}</strong></p>
    @endif

    <form class="search-form" method="GET" action="{{ route('search') }}">
        <input type="text" name="q" value="{{ old('q') }}" placeholder="Search product name...">
        <button type="submit" class="btn">Search</button>
    </form>

    @if ($products->isEmpty())
        <div class="card empty">No product found.</div>
    @else
        <div class="grid">
            @foreach ($products as $product)
                @include('products.card')
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    @endif
@endsection
