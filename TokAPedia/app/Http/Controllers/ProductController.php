<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private const MAX_IMAGE_BYTES = 2 * 1024 * 1024;

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $products = Product::with("category")->orderBy("id", "desc")->paginate(10);

        return view("products.index", ["products" => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view("products.create", ["categories" => Category::orderBy("name")->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $errors = $this->checkInput($request, true);

        if (count($errors) > 0) {
            return back()->withErrors($errors)->withInput();
        }

        $path = "storage/".$request->file("image")->store("products", "public");

        Product::create([
            "category_id" => $request->input("category_id"),
            "name" => trim($request->input("name")),
            "description" => trim($request->input("description")),
            "price" => (int) $request->input("price"),
            "stock" => (int) $request->input("stock"),
            "image" => $path,
        ]);

        return redirect()->route("admin.products.index")->with("success", "Product created.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        return view("products.show", ["product" => $product->load("category")]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        return view("products.edit", [
            "product" => $product,
            "categories" => Category::orderBy("name")->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $errors = $this->checkInput($request, false);

        if (count($errors) > 0) {
            return back()->withErrors($errors)->withInput();
        }

        $data = [
            "category_id" => $request->input("category_id"),
            "name" => trim($request->input("name")),
            "description" => trim($request->input("description")),
            "price" => (int) $request->input("price"),
            "stock" => (int) $request->input("stock"),
        ];

        if ($request->hasFile("image")) {
            $this->deleteImage($product);
            $data["image"] = "storage/".$request->file("image")->store("products", "public");
        }

        $product->update($data);

        return redirect()->route("admin.products.index")->with("success", "Product updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteImage($product);
        $product->delete();

        return redirect()->route("admin.products.index")->with("success", "Product deleted.");
    }

    private function checkInput(Request $request, bool $imageRequired): array
    {
        $errors = [];
        $name = trim((string) $request->input("name"));
        $description = trim((string) $request->input("description"));
        $price = $request->input("price");
        $stock = $request->input("stock");

        if ($name === "") {
            $errors["name"] = "The name field is required.";
        } elseif (strlen($name) > 255) {
            $errors["name"] = "The name must not exceed 255 characters.";
        }

        if ($description === "") {
            $errors["description"] = "The description field is required.";
        } elseif (strlen($description) > 65535) {
            $errors["description"] = "The description must not exceed 65535 characters.";
        }

        if ($price === null || $price === "") {
            $errors["price"] = "The price field is required.";
        } elseif (! ctype_digit((string) $price) || (int) $price < 1) {
            $errors["price"] = "The price must be a whole number of at least 1.";
        } elseif (strlen($price) > 9) {
            $errors["price"] = "The price must not exceed 999999999.";
        }

        if ($stock === null || $stock === "") {
            $errors["stock"] = "The stock field is required.";
        } elseif (! ctype_digit((string) $stock)) {
            $errors["stock"] = "The stock must be a whole number of 0 or more.";
        } elseif (strlen($stock) > 9) {
            $errors["stock"] = "The stock must not exceed 999999999.";
        }

        $categoryId = (string) $request->input("category_id");

        if (! ctype_digit($categoryId) || ! Category::where("id", $categoryId)->exists()) {
            $errors["category_id"] = "Please choose a category.";
        }

        if ($request->hasFile("image")) {
            $image = $request->file("image");

            if (is_array($image)) {
                $errors["image"] = "The image must be a single file.";
            } elseif (! $image->isValid() || ! in_array($image->extension(), ["jpg", "jpeg", "png", "gif", "webp"])) {
                $errors["image"] = "The image must be a jpg, png, gif or webp file.";
            } elseif ($image->getSize() > self::MAX_IMAGE_BYTES) {
                $errors["image"] = "The image must not be larger than 2 MB.";
            }
        } elseif ($imageRequired) {
            $errors["image"] = "The image field is required.";
        }

        return $errors;
    }

    private function deleteImage(Product $product): void
    {
        if (str_starts_with($product->image, "storage/")) {
            Storage::disk("public")->delete(Str::after($product->image, "storage/"));
        }
    }
}
