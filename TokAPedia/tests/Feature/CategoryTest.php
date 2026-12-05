<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_list_is_shown(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Gadgets']);

        $response = $this->actingAs($admin)->get(route('admin.categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Gadgets');
    }

    public function test_category_can_be_created(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Toys']);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Toys']);
    }

    public function test_category_name_is_required_and_unique(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Toys']);

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => ''])->assertSessionHasErrors('name');
        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Toys'])->assertSessionHasErrors('name');
    }

    public function test_category_can_be_renamed(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Old']);

        $response = $this->actingAs($admin)->put(route('admin.categories.update', $category), ['name' => 'New']);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'New']);
    }
}
