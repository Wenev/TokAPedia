<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "TokAPedia")</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    @vite(["resources/css/app.css", "resources/js/app.js"])
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="{{ route("home") }}">TokAPedia</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route("home") }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route("search") }}">Search</a></li>
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route("login") }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route("register") }}">Register</a></li>
                    @endguest
                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route("admin.products.index") }}">Manage Product</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route("admin.categories.index") }}">Manage Category</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route("cart.index") }}">Cart</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route("transactions.index") }}">History</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{ route("profile.edit") }}">{{ auth()->user()->username }}</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route("logout") }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Logout</button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <div>
            <!-- When there is no desire, all things are at peace. - Laozi -->
            @if (session("success"))
                <div class="alert alert-success">{{ session("success") }}</div>
            @endif
            @if (session("error"))
                <div class="alert alert-danger">{{ session("error") }}</div>
            @endif

            @error("quantity")
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            @yield("content")
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
