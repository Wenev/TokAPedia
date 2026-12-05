@extends("layouts.app")

@section("title", "Manage Product")

@section("content")
<div>
    <!-- When there is no desire, all things are at peace. - Laozi -->
    <h1>Manage Product</h1>

    <a class="btn btn-primary mb-3" href="{{ route("admin.products.create") }}">Create Product</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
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
                    <td>{{ $product->id }}</td>
                    <td><img class="img-thumbnail" src="{{ asset($product->image) }}" alt="{{ $product->name }}" width="80"></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ",", ".") }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a class="btn btn-secondary" href="{{ route("admin.products.edit", $product) }}">Update</a>
                        <form class="d-inline" method="POST" action="{{ route("admin.products.destroy", $product) }}">
                            @csrf
                            @method("DELETE")
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No product found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection
