<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_and_home_pages_render_for_guest(): void
    {
        $this->withoutVite();

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Login')
            ->assertSee('Register');
        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);
    }

    public function test_home_page_displays_role_specific_nav_and_last_search(): void
    {
        $this->withoutVite();

        $member = User::factory()->create([
            'username' => 'navmember',
            'email' => 'navmember@example.com',
            'address' => '10 Member St',
            'role' => 'member',
        ]);

        $admin = User::factory()->create([
            'username' => 'navadmin',
            'email' => 'navadmin@example.com',
            'address' => '20 Admin St',
            'role' => 'admin',
        ]);

        $this->actingAs($member)
            ->withSession(['last_search' => 'Keyboard'])
            ->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Cart')
            ->assertSee('History')
            ->assertSee('navmember')
            ->assertSee('Keyboard');

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Manage Product')
            ->assertSee('Manage Category')
            ->assertSee('navadmin');
    }

    public function test_user_can_login_by_email(): void
    {
        $user = User::factory()->create([
            'username' => 'memberone',
            'email' => 'memberone@example.com',
            'address' => '123 Main St',
            'role' => 'member',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'login' => 'memberone@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_by_username(): void
    {
        $user = User::factory()->create([
            'username' => 'membertwo',
            'email' => 'membertwo@example.com',
            'address' => '456 Main St',
            'role' => 'member',
            'password' => 'secret123',
        ]);

        $response = $this->post('/login', [
            'login' => 'membertwo',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_bad_password(): void
    {
        User::factory()->create([
            'username' => 'memberthree',
            'email' => 'memberthree@example.com',
            'address' => '789 Main St',
            'role' => 'member',
            'password' => 'secret123',
        ]);

        $response = $this->from(route('login'))->post('/login', [
            'login' => 'memberthree@example.com',
            'password' => 'wrongpass',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_user_can_register_as_member_and_is_logged_in(): void
    {
        $response = $this->post('/register', [
            'username' => 'newmember',
            'name' => 'New Member',
            'email' => 'newmember@example.com',
            'address' => '100 Market Rd',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'newmember',
            'email' => 'newmember@example.com',
            'role' => 'member',
        ]);
    }

    public function test_register_validation_rejects_invalid_input(): void
    {
        User::factory()->create([
            'username' => 'takenuser',
            'email' => 'taken@example.com',
            'address' => '111 Existing Ave',
            'role' => 'member',
            'password' => 'password123',
        ]);

        $emptyResponse = $this->from(route('register'))->post('/register', []);
        $emptyResponse->assertRedirect(route('register'));
        $emptyResponse->assertSessionHasErrors(['username', 'name', 'email', 'address', 'password']);

        $invalidEmailResponse = $this->from(route('register'))->post('/register', [
            'username' => 'validuser',
            'name' => 'Valid Name',
            'email' => 'not-an-email',
            'address' => '123 Street',
            'password' => 'password123',
        ]);
        $invalidEmailResponse->assertSessionHasErrors('email');

        $duplicateEmailResponse = $this->from(route('register'))->post('/register', [
            'username' => 'anotheruser',
            'name' => 'Another Name',
            'email' => 'taken@example.com',
            'address' => '123 Street',
            'password' => 'password123',
        ]);
        $duplicateEmailResponse->assertSessionHasErrors('email');

        $duplicateUsernameResponse = $this->from(route('register'))->post('/register', [
            'username' => 'takenuser',
            'name' => 'Another Name',
            'email' => 'unique@example.com',
            'address' => '123 Street',
            'password' => 'password123',
        ]);
        $duplicateUsernameResponse->assertSessionHasErrors('username');

        $shortPasswordResponse = $this->from(route('register'))->post('/register', [
            'username' => 'shortpassuser',
            'name' => 'Short Pass',
            'email' => 'shortpass@example.com',
            'address' => '123 Street',
            'password' => 'short',
        ]);
        $shortPasswordResponse->assertSessionHasErrors('password');
    }

    public function test_guest_is_redirected_to_login_from_auth_routes(): void
    {
        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_to_home_from_guest_routes(): void
    {
        $user = User::factory()->create([
            'username' => 'loggedinuser',
            'email' => 'loggedin@example.com',
            'address' => '555 Home Blvd',
            'role' => 'member',
            'password' => 'password123',
        ]);

        $this->actingAs($user)->get(route('login'))->assertRedirect(route('home'));
        $this->actingAs($user)->get(route('register'))->assertRedirect(route('home'));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create([
            'username' => 'logoutuser',
            'email' => 'logout@example.com',
            'address' => '777 Exit Ln',
            'role' => 'member',
            'password' => 'password123',
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_role_helpers(): void
    {
        $admin = User::factory()->create([
            'username' => 'adminuser',
            'email' => 'adminuser@example.com',
            'address' => '1 Admin Way',
            'role' => 'admin',
        ]);

        $member = User::factory()->create([
            'username' => 'memberuser',
            'email' => 'memberuser@example.com',
            'address' => '2 Member Way',
            'role' => 'member',
        ]);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isMember());
        $this->assertTrue($member->isMember());
        $this->assertFalse($member->isAdmin());
    }
}
