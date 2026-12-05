@extends("layouts.app")

@section("title", "Profile")

@section("content")
<div>
    <!-- The only way to do great work is to love what you do. - Steve Jobs -->
    <h1>Profile</h1>

    <form class="card stack" method="POST" action="{{ route("profile.update") }}">
        @csrf
        @method("PUT")
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old("username", $user->username) }}">
        @error("username")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="{{ old("name", $user->name) }}">
        @error("name")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="{{ old("email", $user->email) }}">
        @error("email")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3">{{ old("address", $user->address) }}</textarea>
        @error("address")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label for="password">New Password (leave blank to keep the current one)</label>
        <input type="password" id="password" name="password">
        @error("password")
            <p class="field-error">{{ $message }}</p>
        @enderror

        <label>Role</label>
        <input type="text" value="{{ $user->role }}" disabled>

        <div class="actions">
            <button type="submit" class="btn">Save</button>
        </div>
    </form>
</div>
@endsection
