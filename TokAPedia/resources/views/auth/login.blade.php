@extends("layouts.app")

@section("title", "Login - TokAPedia")

@section("content")
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-body">
                <h1 class="h3">Login</h1>
                <form method="POST" action="{{ route("login") }}">
                    @csrf

                    <label class="form-label" for="login">Email or Username</label>
                    <input class="form-control" id="login" type="text" name="login" value="{{ old("login") }}" required autofocus>
                    @error("login")
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <label class="form-label mt-3" for="password">Password</label>
                    <input class="form-control" id="password" type="password" name="password" required>
                    @error("password")
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn btn-primary mt-3">Login</button>
                    <a class="btn btn-secondary mt-3" href="{{ route("register") }}">Register</a>
                </form>
            </div>
        </div>
    </div>
@endsection
