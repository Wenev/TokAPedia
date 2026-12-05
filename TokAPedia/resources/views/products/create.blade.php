@extends("layouts.app")

@section("title", "Create Product")

@section("content")
<div>
    <!-- An unexamined life is not worth living. - Socrates -->
    <h1>Create Product</h1>

    <form class="card stack" method="POST" action="{{ route("admin.products.store") }}" enctype="multipart/form-data">
        @csrf
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old("name") }}">
        @error("name")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old("description") }}</textarea>
        @error("description")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="price">Price</label>
        <input type="number" id="price" name="price" value="{{ old("price") }}">
        @error("price")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" value="{{ old("stock") }}">
        @error("stock")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old("category_id") == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error("category_id")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="image">Image</label>
        <input type="file" id="image" name="image">
        @error("image")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <div class="actions">
            <button type="submit" class="btn">Create</button>
            <a class="btn btn-secondary" href="{{ route("admin.products.index") }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
