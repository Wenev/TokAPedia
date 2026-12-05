<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login_for_protected_pages(): void
    {
        $this->get(route('cart.index'))->assertRedirect(route('login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_member_cannot_open_admin_pages(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)->get(route('admin.products.index'))->assertRedirect(route('home'));
        $this->actingAs($member)->get(route('admin.categories.index'))->assertRedirect(route('home'));
    }

    public function test_admin_cannot_open_member_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('cart.index'))->assertRedirect(route('home'));
        $this->actingAs($admin)->get(route('transactions.index'))->assertRedirect(route('home'));
    }

    public function test_guest_sees_login_to_buy_and_member_sees_quantity_field(): void
    {
        $product = Product::factory()->create();

        $this->get(route('products.show', $product))->assertSee('Login to Buy');
        $this->actingAs(User::factory()->create())->get(route('products.show', $product))->assertSee('name="quantity"', false);
    }

    public function test_navigation_differs_per_role(): void
    {
        $this->get(route('home'))->assertSee('Register');
        $this->actingAs(User::factory()->create())->get(route('home'))->assertSee('History')->assertDontSee('Manage Product');
        $this->actingAs(User::factory()->admin()->create())->get(route('home'))->assertSee('Manage Product')->assertDontSee('History');
    }
}
