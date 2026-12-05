@extends('layouts.app')

@section('title', 'Search')

@section('content')
<div>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
    <h1>Search</h1>

    <form class="search-form" method="GET" action="{{ route('search') }}">
        <input type="text" name="q" value="{{ $q }}" placeholder="Search product name...">
        <button type="submit" class="btn">Search</button>
    </form>
    @error('q')
        <p class="field-error">{{ $message }}</p>
    @enderror

    @if ($products !== null)
        @if ($products->isEmpty())
            <div class="card empty">No product found.</div>
        @else
            <div class="grid">
                @foreach ($products as $product)
                    @include('products.card')
                @endforeach
            </div>

            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    @endif
</div>
@endsection
