<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ["Electronics", "Fashion", "Home and Living", "Books", "Sports", "Beauty", "Music", "Food and Drink"];

        foreach ($names as $name) {
            Category::create(["name" => $name]);
        }
    }
}
