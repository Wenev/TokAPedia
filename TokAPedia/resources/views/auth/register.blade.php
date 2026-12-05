@extends("layouts.app")

@section("title", "Register - TokAPedia")

@section("content")
    <div class="card" style="max-width: 520px; margin: 0 auto;">
        <h1>Register</h1>
        <form class="stack" method="POST" action="{{ route("register") }}">
            @csrf

            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old("username") }}" required autofocus>
            @error("username")
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="name">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old("name") }}" required>
            @error("name")
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old("email") }}" required>
            @error("email")
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="address">Address</label>
            <textarea id="address" name="address" rows="3" required>{{ old("address") }}</textarea>
            @error("address")
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error("password")
                <p class="field-error">{{ $message }}</p>
            @enderror

            <div class="actions" style="margin-top: 16px;">
                <button type="submit" class="btn">Register</button>
                <a class="btn btn-secondary" href="{{ route("login") }}">Login</a>
            </div>
        </form>
    </div>
@endsection
