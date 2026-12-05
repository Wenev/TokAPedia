@extends("layouts.app")

@section("title", "Update Product")

@section("content")
<div>
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
    <h1>Update Product</h1>

    <form method="POST" action="{{ route("admin.products.update", $product) }}" enctype="multipart/form-data">
        @csrf
        @method("PUT")
        <label class="form-label" for="name">Name</label>
        <input class="form-control" type="text" id="name" name="name" value="{{ old("name", $product->name) }}">
        @error("name")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4">{{ old("description", $product->description) }}</textarea>
        @error("description")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="price">Price</label>
        <input class="form-control" type="number" id="price" name="price" value="{{ old("price", $product->price) }}">
        @error("price")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="stock">Stock</label>
        <input class="form-control" type="number" id="stock" name="stock" value="{{ old("stock", $product->stock) }}">
        @error("stock")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="category_id">Category</label>
        <select class="form-select" id="category_id" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old("category_id", $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error("category_id")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="image">Image</label>
        <div><img class="img-thumbnail mb-2" src="{{ asset($product->image) }}" alt="{{ $product->name }}" width="160"></div>
        <input class="form-control" type="file" id="image" name="image">
        @error("image")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-3">Update Product</button>
        <a class="btn btn-secondary mt-3" href="{{ route("admin.products.index") }}">Cancel</a>
    </form>
</div>
@endsection
