<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_can_be_updated_but_not_the_role(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'username' => 'newname',
            'name' => 'New Name',
            'email' => 'new@example.com',
            'address' => 'New Street 1',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'username' => 'newname', 'email' => 'new@example.com', 'role' => 'member']);
    }

    public function test_profile_email_must_be_unique_except_own(): void
    {
        $other = User::factory()->create();
        $user = User::factory()->create();
        $data = ['username' => $user->username, 'name' => $user->name, 'address' => $user->address];

        $this->actingAs($user)->put(route('profile.update'), $data + ['email' => $other->email])->assertSessionHasErrors('email');
        $this->actingAs($user)->put(route('profile.update'), $data + ['email' => $user->email])->assertSessionHasNoErrors();
    }

    public function test_profile_fields_are_required(): void
    {
        $this->actingAs(User::factory()->create())->put(route('profile.update'), [])
            ->assertSessionHasErrors(['username', 'name', 'email', 'address']);
    }
}
