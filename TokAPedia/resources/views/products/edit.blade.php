@extends('layouts.app')

@section('title', 'Update Product')

@section('content')
<div>
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
    <h1>Update Product</h1>

    <form class="card stack" method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}">
        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
        @error('description')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="price">Price</label>
        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}">
        @error('price')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}">
        @error('stock')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="image">Image</label>
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" width="160">
        <input type="file" id="image" name="image">
        @error('image')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <div class="actions">
            <button type="submit" class="btn">Update</button>
            <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
