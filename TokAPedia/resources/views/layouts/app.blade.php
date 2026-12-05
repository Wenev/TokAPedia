<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TokAPedia')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="navbar">
        <a class="brand" href="{{ route('home') }}">TokAPedia</a>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('search') }}">Search</a>
            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endguest
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}">Manage Product</a>
                    <a href="{{ route('admin.categories.index') }}">Manage Category</a>
                @else
                    <a href="{{ route('cart.index') }}">Cart</a>
                    <a href="{{ route('transactions.index') }}">History</a>
                @endif
                <a href="{{ route('profile.edit') }}">{{ auth()->user()->username }}</a>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-button">Logout</button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="container">
        <div>
            <!-- When there is no desire, all things are at peace. - Laozi -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @error('quantity')
                <div class="alert alert-error">{{ $message }}</div>
            @enderror

            @yield('content')
        </div>
    </main>
</body>
</html>
