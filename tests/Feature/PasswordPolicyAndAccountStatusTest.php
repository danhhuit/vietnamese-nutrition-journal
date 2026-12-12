<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class PasswordPolicyAndAccountStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_password_change_rejects_missing_character_classes(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        foreach (['short1A!', 'lowercase123!', 'UPPERCASE123!', 'NoNumbersHere!', 'NoSymbols1234', 'Aa1!'.str_repeat('x', 125)] as $weak) {
            $this->actingAs($admin)->patch(route('admin.users.password', $user), [
                'password' => $weak, 'password_confirmation' => $weak,
            ])->assertSessionHasErrors('password');
        }

        $this->patch(route('admin.users.password', $user), [
            'password' => 'StrongChange123!', 'password_confirmation' => 'StrongChange123!',
        ])->assertSessionHasNoErrors();
    }

    public function test_admin_user_cards_show_colored_account_status_without_demo_badge(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['email' => 'lan.nguyen@example.test', 'status' => 'active']);
        User::factory()->create(['email' => 'tung.bui@example.test', 'status' => 'locked']);

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()->assertSee('Đang hoạt động')->assertSee('Đã khóa')
            ->assertDontSee('Tài khoản mô phỏng')
            ->assertSee('bg-emerald-100')->assertSee('bg-red-100');
    }
}
