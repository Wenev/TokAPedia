<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_finds_products_by_name(): void
    {
        Product::factory()->create(['name' => 'Blue Laptop']);
        Product::factory()->create(['name' => 'Red Shoes']);

        $response = $this->get(route('search', ['q' => 'laptop']));

        $response->assertSee('Blue Laptop')->assertDontSee('Red Shoes');
    }

    public function test_search_without_results_shows_message(): void
    {
        $this->get(route('search', ['q' => 'zzz']))->assertSee('No product found.');
    }

    public function test_search_requires_input(): void
    {
        $this->from(route('search'))->get(route('search', ['q' => '']))->assertSessionHasErrors('q');
    }

    public function test_search_results_are_paginated(): void
    {
        Product::factory()->count(15)->create(['name' => 'Gadget']);

        $this->get(route('search', ['q' => 'Gadget']))
            ->assertViewHas('products', fn ($products) => $products->count() === 12 && $products->total() === 15);
    }

    public function test_home_shows_last_searched_name(): void
    {
        $this->get(route('search', ['q' => 'laptop']));

        $this->get(route('home'))->assertSee('laptop');
    }
}
