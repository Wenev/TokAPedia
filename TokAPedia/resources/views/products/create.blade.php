@extends("layouts.app")

@section("title", "Create Product")

@section("content")
<div>
    <!-- An unexamined life is not worth living. - Socrates -->
    <h1>Create Product</h1>

    <form method="POST" action="{{ route("admin.products.store") }}" enctype="multipart/form-data">
        @csrf
        <label class="form-label" for="name">Name</label>
        <input class="form-control" type="text" id="name" name="name" value="{{ old("name") }}">
        @error("name")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4">{{ old("description") }}</textarea>
        @error("description")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="price">Price</label>
        <input class="form-control" type="number" id="price" name="price" value="{{ old("price") }}">
        @error("price")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="stock">Stock</label>
        <input class="form-control" type="number" id="stock" name="stock" value="{{ old("stock") }}">
        @error("stock")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="category_id">Category</label>
        <select class="form-select" id="category_id" name="category_id">
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old("category_id") == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error("category_id")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="image">Image</label>
        <input class="form-control" type="file" id="image" name="image">
        @error("image")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-3">Save Product</button>
        <a class="btn btn-secondary mt-3" href="{{ route("admin.products.index") }}">Cancel</a>
    </form>
</div>
@endsection
