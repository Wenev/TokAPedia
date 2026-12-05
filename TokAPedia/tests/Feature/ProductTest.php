<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_list_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        Product::factory()->count(12)->create();

        $response = $this->actingAs($admin)->get(route('admin.products.index'));

        $response->assertStatus(200);
        $response->assertViewHas('products', fn ($products) => $products->count() === 10 && $products->total() === 12);
    }

    public function test_product_can_be_created(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Phone',
            'description' => 'A phone',
            'price' => 1500000,
            'stock' => 5,
            'category_id' => $category->id,
            'image' => UploadedFile::fake()->create('phone.png', 10),
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Phone', 'stock' => 5]);
    }

    public function test_product_fields_are_required(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), []);

        $response->assertSessionHasErrors(['name', 'description', 'price', 'stock', 'category_id', 'image']);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_can_be_updated_without_new_image(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['image' => 'images/products/product-1.svg']);

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Renamed',
            'description' => $product->description,
            'price' => 2000,
            'stock' => 3,
            'category_id' => $product->category_id,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Renamed', 'image' => 'images/products/product-1.svg']);
    }

    public function test_product_can_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
