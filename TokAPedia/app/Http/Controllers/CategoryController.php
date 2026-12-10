<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = Category::orderBy("name")->get();

        return view("categories.index", ["categories" => $categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $name = trim((string) $request->input("name"));

        if ($name === "") {
            return back()->withErrors(["name" => "The category name field is required."])->withInput();
        }
        if (strlen($name) > 255) {
            return back()->withErrors(["name" => "The category name must not exceed 255 characters."])->withInput();
        }
        if (Category::where("name", $name)->exists()) {
            return back()->withErrors(["name" => "The category name has already been taken."])->withInput();
        }

        Category::create(["name" => $name]);

        return redirect()->route("admin.categories.index")->with("success", "Category created.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $name = trim((string) $request->input("name"));

        if ($name === "") {
            return back()->withErrors(["name_{$category->id}" => "The category name field is required."])->withInput();
        }
        if (strlen($name) > 255) {
            return back()->withErrors(["name_{$category->id}" => "The category name must not exceed 255 characters."])->withInput();
        }
        if (Category::where("name", $name)->where("id", "!=", $category->id)->exists()) {
            return back()->withErrors(["name_{$category->id}" => "The category name has already been taken."])->withInput();
        }

        $category->update(["name" => $name]);

        return redirect()->route("admin.categories.index")->with("success", "Category updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }
}
