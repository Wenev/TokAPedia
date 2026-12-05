<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $products = Product::with('category')->orderBy('id', 'desc')->paginate(12);

        return view('home', [
            'products' => $products,
            'lastSearch' => $request->session()->get('last_search'),
        ]);
    }
}
