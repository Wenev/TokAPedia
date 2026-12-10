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
        $login = trim((string) $request->input("login"));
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
        $username = trim((string) $request->input("username"));
        $name = trim((string) $request->input("name"));
        $email = trim((string) $request->input("email"));
        $address = trim((string) $request->input("address"));
        $password = (string) $request->input("password");

        $errors = [];

        if ($username === "") {
            $errors["username"] = "The username field is required.";
        } elseif (strlen($username) > 255) {
            $errors["username"] = "The username must not exceed 255 characters.";
        } elseif (User::where("username", $username)->exists()) {
            $errors["username"] = "The username has already been taken.";
        }

        if ($name === "") {
            $errors["name"] = "The full name field is required.";
        } elseif (strlen($name) > 255) {
            $errors["name"] = "The full name must not exceed 255 characters.";
        }

        if ($email === "") {
            $errors["email"] = "The email field is required.";
        } elseif (strlen($email) > 255) {
            $errors["email"] = "The email must not exceed 255 characters.";
        } elseif (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "The email must be a valid email address.";
        } elseif (User::where("email", $email)->exists()) {
            $errors["email"] = "The email has already been taken.";
        }

        if ($address === "") {
            $errors["address"] = "The address field is required.";
        } elseif (strlen($address) > 65535) {
            $errors["address"] = "The address must not exceed 65535 characters.";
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
