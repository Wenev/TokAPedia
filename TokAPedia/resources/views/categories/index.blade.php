@extends("layouts.app")

@section("title", "Manage Category")

@section("content")
<div>
    <!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
    <h1>Manage Category</h1>

    <form class="card row-form" method="POST" action="{{ route("admin.categories.store") }}">
        @csrf
        <input type="text" name="name" value="{{ old("name") }}" placeholder="New category name">
        <button type="submit" class="btn">Create</button>
    </form>
    @error("name")
        <p class="field-error">{{ $message }}</p>
    @enderror

    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Rename</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>
                        <form class="row-form" method="POST" action="{{ route("admin.categories.update", $category) }}">
                            @csrf
                            @method("PUT")
                            <input type="text" name="name" value="{{ $errors->has("name_".$category->id) ? old("name") : $category->name }}">
                            <button type="submit" class="btn btn-secondary">Update</button>
                        </form>
                        @error("name_".$category->id)
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
