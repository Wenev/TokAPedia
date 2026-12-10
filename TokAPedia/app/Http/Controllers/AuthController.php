<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view("auth.login");
    }

    public function login(Request $request): RedirectResponse
    {
        $login = (string) $request->input("login");
        $password = (string) $request->input("password");

        if ($login === "") {
            return back()->withErrors(["login" => "The email or username field is required."])->onlyInput("login");
        }

        if ($password === "") {
            return back()->withErrors(["password" => "The password field is required."])->onlyInput("login");
        }

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? "email" : "username";

        if (Auth::attempt([$field => $login, "password" => $password])) {
            $request->session()->regenerate();

            return redirect()->intended(route("home"));
        }

        return back()->withErrors(["login" => "The provided credentials do not match our records."])->onlyInput("login");
    }

    public function showRegister(): View
    {
        return view("auth.register");
    }

    public function register(Request $request): RedirectResponse
    {
        $username = (string) $request->input("username");
        $name = (string) $request->input("name");
        $email = (string) $request->input("email");
        $address = (string) $request->input("address");
        $password = (string) $request->input("password");

        $errors = [];

        if ($username === "") {
            $errors["username"] = "The username field is required.";
        } elseif (User::where("username", $username)->exists()) {
            $errors["username"] = "The username has already been taken.";
        }

        if ($name === "") {
            $errors["name"] = "The full name field is required.";
        }

        if ($email === "") {
            $errors["email"] = "The email field is required.";
        } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "The email must be a valid email address.";
        } elseif (User::where("email", $email)->exists()) {
            $errors["email"] = "The email has already been taken.";
        }

        if ($address === "") {
            $errors["address"] = "The address field is required.";
        }

        if ($password === "") {
            $errors["password"] = "The password field is required.";
        } elseif (strlen($password) < 8) {
            $errors["password"] = "The password must be at least 8 characters.";
        }

        if (count($errors) > 0) {
            return back()->withErrors($errors)->withInput($request->except("password"));
        }

        $user = User::create([
            "username" => $username,
            "name" => $name,
            "email" => $email,
            "address" => $address,
            "password" => $password,
            "role" => "member",
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route("home");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route("login");
    }
}
