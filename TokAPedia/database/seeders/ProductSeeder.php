<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id');

        $products = [
            ['category' => 'Music', 'name' => 'Radiohead - Kid A', 'description' => 'The fourth studio album by Radiohead, released in 2000.', 'price' => 189000, 'stock' => 25, 'image' => 'images/products/kid-a.png'],
            ['category' => 'Music', 'name' => 'Radiohead - OK Computer', 'description' => 'The third studio album by Radiohead, released in 1997.', 'price' => 179000, 'stock' => 30, 'image' => 'images/products/ok-computer.png'],
            ['category' => 'Electronics', 'name' => 'iPhone 16e', 'description' => 'Apple smartphone with a 6.1 inch display, the A18 chip and 128 GB of storage.', 'price' => 10999000, 'stock' => 12, 'image' => 'images/products/iphone-16e.jpg'],
            ['category' => 'Electronics', 'name' => 'iPhone Duo', 'description' => 'The first foldable iPhone from Apple, released in October 2026.', 'price' => 34999000, 'stock' => 8, 'image' => 'images/products/iphone-duo.jpg'],
            ['category' => 'Food and Drink', 'name' => 'Indomie Mi Goreng Rendang', 'description' => 'Instant fried noodles with rendang flavor, 91 g per pack.', 'price' => 3500, 'stock' => 100, 'image' => 'images/products/indomie.jpg'],
        ];

        foreach ($products as $product) {
            Product::create([
                'category_id' => Category::where('name', $product['category'])->first()->id,
                'name' => $product['name'],
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'image' => $product['image'],
            ]);
        }

        Product::factory()
            ->count(30)
            ->state(fn (array $attributes) => ['category_id' => $categoryIds->random()])
            ->create();
    }
}
