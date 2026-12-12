<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PasswordVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_fields_have_visibility_controls_across_auth_and_account_pages(): void
    {
        foreach (['/login', '/login/admin', '/register', '/reset-password/example', '/confirm-password'] as $path) {
            if (str_starts_with($path, '/confirm-password')) {
                $this->actingAs(User::factory()->create());
            }

            $this->get($path)->assertOk()->assertSee('data-password-toggle');
        }

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee('data-password-toggle');
        $this->get(route('profile.edit'))->assertOk()->assertSee('data-password-toggle');
    }
}
