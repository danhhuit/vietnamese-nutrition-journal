<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\QueuedResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, QueuedResetPassword::class);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, QueuedResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, QueuedResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'StrongReset123!',
                'password_confirmation' => 'StrongReset123!',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            $this->assertTrue(Hash::check('StrongReset123!', $user->fresh()->password));
            $this->post('/login', ['email' => $user->email, 'password' => 'StrongReset123!'])
                ->assertRedirect(route('dashboard', absolute: false));

            return true;
        });
    }

    public function test_reset_rejects_weak_password_and_explains_locked_account_after_success(): void
    {
        Notification::fake();
        $user = User::factory()->create(['status' => 'locked']);
        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, QueuedResetPassword::class, function ($notification) use ($user) {
            $payload = ['token' => $notification->token, 'email' => $user->email];
            $this->post('/reset-password', $payload + ['password' => 'weakpassword', 'password_confirmation' => 'weakpassword'])
                ->assertSessionHasErrors('password');
            $this->post('/reset-password', $payload + ['password' => 'StrongReset123!', 'password_confirmation' => 'StrongReset123!'])
                ->assertRedirect(route('login'))->assertSessionHas('status', 'Mật khẩu đã được đổi. Tài khoản đang bị khóa; vui lòng liên hệ quản trị viên để mở khóa.');

            return true;
        });
    }
}
