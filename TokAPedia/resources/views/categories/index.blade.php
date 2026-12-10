@extends("layouts.app")

@section("title", "Manage Category")

@section("content")
<div>
    <!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
    <h1>Manage Category</h1>

    <div class="row">
        <div class="col-md-4">
            <form class="input-group mb-3" method="POST" action="{{ route("admin.categories.store") }}">
                @csrf
                <input class="form-control" type="text" name="name" value="{{ $errors->has("name") ? old("name") : "" }}" placeholder="New category name">
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
            @error("name")
                <div class="text-danger mb-3">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-8">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Update Name</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                <form class="input-group" method="POST" action="{{ route("admin.categories.update", $category) }}">
                                    @csrf
                                    @method("PUT")
                                    <input class="form-control" type="text" name="name" value="{{ $errors->has("name_".$category->id) ? old("name") : $category->name }}">
                                    <button type="submit" class="btn btn-secondary">Save</button>
                                </form>
                                @error("name_".$category->id)
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
