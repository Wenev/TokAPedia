@extends('layouts.app')

@section('title', 'Manage Product')

@section('content')
<div>
    <!-- When there is no desire, all things are at peace. - Laozi -->
    <h1>Manage Product</h1>

    <p><a class="btn" href="{{ route('admin.products.create') }}">Create Product</a></p>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td><img src="{{ asset($product->image) }}" alt="{{ $product->name }}"></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-secondary" href="{{ route('admin.products.edit', $product) }}">Update</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">No product found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrap">{{ $products->links() }}</div>
</div>
@endsection
