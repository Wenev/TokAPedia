@extends("layouts.app")

@section("title", "Profile")

@section("content")
<div>
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
    <h1>Profile</h1>

    <form method="POST" action="{{ route("profile.update") }}">
        @csrf
        @method("PUT")
        <label class="form-label" for="username">Username</label>
        <input class="form-control" type="text" id="username" name="username" value="{{ old("username", $user->username) }}">
        @error("username")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="name">Full Name</label>
        <input class="form-control" type="text" id="name" name="name" value="{{ old("name", $user->name) }}">
        @error("name")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="email">Email</label>
        <input class="form-control" type="text" id="email" name="email" value="{{ old("email", $user->email) }}">
        @error("email")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="address">Address</label>
        <textarea class="form-control" id="address" name="address" rows="3">{{ old("address", $user->address) }}</textarea>
        @error("address")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="password">New Password (leave blank to keep the current one)</label>
        <input class="form-control" type="password" id="password" name="password">
        @error("password")
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <label class="form-label mt-3" for="role">Role</label>
        <input class="form-control" type="text" id="role" value="{{ $user->role }}" disabled>

        <button type="submit" class="btn btn-primary mt-3">Update Profile</button>
    </form>
</div>
@endsection
