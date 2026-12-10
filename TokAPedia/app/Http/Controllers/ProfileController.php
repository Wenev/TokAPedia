<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view("profile.edit", ["user" => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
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
        } elseif (User::where("username", $username)->where("id", "!=", $user->id)->exists()) {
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
        } elseif (User::where("email", $email)->where("id", "!=", $user->id)->exists()) {
            $errors["email"] = "The email has already been taken.";
        }

        if ($address === "") {
            $errors["address"] = "The address field is required.";
        } elseif (strlen($address) > 65535) {
            $errors["address"] = "The address must not exceed 65535 characters.";
        }

        if ($password !== "" && strlen($password) < 8) {
            $errors["password"] = "The password must be at least 8 characters.";
        }

        if (count($errors) > 0) {
            return back()->withErrors($errors)->withInput($request->except("password"));
        }

        $data = ["username" => $username, "name" => $name, "email" => $email, "address" => $address];

        if ($password !== "") {
            $data["password"] = $password;
        }

        $user->update($data);

        return redirect()->route("profile.edit")->with("success", "Profile updated.");
    }
}
