@extends("layouts.app")

@section("title", "Register - TokAPedia")

@section("content")
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-body">
                <h1 class="h3">Register</h1>
                <form method="POST" action="{{ route("register") }}">
                    @csrf

                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" id="username" type="text" name="username" value="{{ old("username") }}" required autofocus>
                    @error("username")
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <label class="form-label mt-3" for="name">Full Name</label>
                    <input class="form-control" id="name" type="text" name="name" value="{{ old("name") }}" required>
                    @error("name")
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <label class="form-label mt-3" for="email">Email</label>
                    <input class="form-control" id="email" type="email" name="email" value="{{ old("email") }}" required>
                    @error("email")
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <label class="form-label mt-3" for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required>{{ old("address") }}</textarea>
                    @error("address")
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <label class="form-label mt-3" for="password">Password</label>
                    <input class="form-control" id="password" type="password" name="password" required>
                    @error("password")
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn btn-primary mt-3">Register</button>
                    <a class="btn btn-secondary mt-3" href="{{ route("login") }}">Login</a>
                </form>
            </div>
        </div>
    </div>
@endsection
