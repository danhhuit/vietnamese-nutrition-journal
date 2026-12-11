<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

final class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_and_users_are_forbidden_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login/admin');

        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_find_lock_unlock_and_change_a_users_password(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->get(route('admin.users.index', ['q' => $user->email]))
            ->assertOk()->assertSee($user->email)->assertDontSee($admin->email);
        $this->actingAs($admin)->patch("/admin/users/{$user->id}/toggle-status")
            ->assertRedirect();

        self::assertSame('locked', $user->fresh()->status);
        $this->patch(route('admin.users.toggle-status', $user))->assertRedirect();
        self::assertSame('active', $user->fresh()->status);
        $this->patch(route('admin.users.password', $user), [
            'password' => 'UpdatedPassword123!',
            'password_confirmation' => 'UpdatedPassword123!',
        ])->assertRedirect()->assertSessionHasNoErrors();
        self::assertTrue(Hash::check('UpdatedPassword123!', $user->fresh()->password));
    }
}
