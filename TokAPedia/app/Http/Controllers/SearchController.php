<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        if (! $request->has("q")) {
            return view("search", ["products" => null, "q" => ""]);
        }

        $q = trim((string) $request->query("q"));

        if ($q === "") {
            return back()->withErrors(["q" => "Please enter a product name to search."]);
        }

        $request->session()->put("last_search", $q);

        $products = Product::with("category")
            ->where("name", "like", "%".addcslashes($q, "%_\\")."%")
            ->orderBy("name")
            ->paginate(12)
            ->withQueryString();

        return view("search", ["products" => $products, "q" => $q]);
    }
}
