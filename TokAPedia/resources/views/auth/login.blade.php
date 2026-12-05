@extends('layouts.app')

@section('title', 'Login - TokAPedia')

@section('content')
    <div class="card" style="max-width: 480px; margin: 0 auto;">
        <h1>Login</h1>
        <form class="stack" method="POST" action="{{ route('login') }}">
            @csrf

            <label for="login">Email or Username</label>
            <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus>
            @error('login')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <div class="actions" style="margin-top: 16px;">
                <button type="submit" class="btn">Login</button>
                <a class="btn btn-secondary" href="{{ route('register') }}">Register</a>
            </div>
        </form>
    </div>
@endsection
