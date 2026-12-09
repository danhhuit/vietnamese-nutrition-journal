<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\User;
use App\Notifications\ActionNotice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

final class RolePortalAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_and_admin_login_portals_are_separate(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->get('/login/admin')->assertOk()->assertSee('Đăng nhập quản trị');
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login/admin', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login/admin', ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard', absolute: false));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_password_reset_returns_to_admin_login(): void
    {
        $admin = User::factory()->admin()->create();
        $token = Password::createToken($admin);
        $this->post(route('password.store'), [
            'token' => $token, 'email' => $admin->email,
            'password' => 'UpdatedPassword123!', 'password_confirmation' => 'UpdatedPassword123!',
        ])->assertRedirect(route('login.admin'));
    }

    public function test_admin_cannot_open_user_nutrition_tools(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create();
        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.dashboard'));
        foreach (['/dashboard', '/suggestions', '/health-profile', '/journal', '/favorites', '/reports', '/calculator', '/dishes'] as $path) {
            $this->get($path)->assertForbidden();
        }
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Hồ sơ sức khỏe');
        $this->get(route('admin.users.index'))->assertOk()->assertSee('Chưa thiết lập');
        $this->delete(route('profile.destroy'), ['password' => 'password'])->assertForbidden();
    }

    public function test_action_notifications_are_visible_and_can_be_marked_read(): void
    {
        $user = User::factory()->create();
        $dish = Dish::factory()->create();
        $this->actingAs($user)->post(route('journal.store'), [
            'dish_id' => $dish->id, 'meal_type' => 'lunch', 'quantity' => 1, 'logged_on' => today()->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseCount('notifications', 1);
        $this->getJson(route('notifications.index'))->assertOk()->assertJsonPath('unread_count', 1);
        $id = $user->notifications()->firstOrFail()->id;
        $this->patchJson(route('notifications.read', $id))->assertOk()->assertJsonPath('unread_count', 0);
        $this->actingAs(User::factory()->create())->patchJson(route('notifications.read', $id))->assertNotFound();
    }

    public function test_poll_limit_does_not_block_marking_a_notification_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new ActionNotice('Thông báo', '/profile'));
        $this->actingAs($user);

        for ($attempt = 0; $attempt < 60; $attempt++) {
            $this->getJson(route('notifications.index'))->assertOk();
        }

        $this->getJson(route('notifications.index'))->assertTooManyRequests();
        $notice = $user->notifications()->firstOrFail();
        $this->patchJson(route('notifications.read', $notice))
            ->assertOk()->assertJsonPath('unread_count', 0);
    }

    public function test_notification_history_paginates_and_only_shows_the_current_accounts_notices(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $other->notify(new ActionNotice('Thông báo tài khoản khác', '/profile'));

        foreach (range(1, 21) as $number) {
            $user->notify(new ActionNotice('Nhật ký mẫu '.$number, '/profile'));
            $user->notifications()->whereNull('read_at')->update([
                'created_at' => now()->addMinutes($number),
            ]);
            $user->notifications()->latest()->firstOrFail()->markAsRead();
        }

        $history = route('notifications.history');
        $this->get($history)->assertRedirect(route('login'));
        $this->actingAs($user)->get($history)->assertOk()
            ->assertSee('Nhật ký mẫu 21')->assertDontSee('Thông báo tài khoản khác');
        $this->get($history.'?page=2')->assertOk()->assertSee('Nhật ký mẫu 1');

        $user->notify(new ActionNotice('Thông báo chưa đọc', '/profile'));
        $latest = $user->unreadNotifications()->firstOrFail();
        $this->patch(route('notifications.read', $latest))->assertRedirect($history);
        $this->assertNotNull($latest->fresh()->read_at);
    }

    public function test_admin_receives_notice_for_new_registration(): void
    {
        $admin = User::factory()->admin()->create();
        $this->post(route('register.store'), [
            'name' => 'Người dùng mới', 'email' => 'new-user@example.test',
            'password' => 'Password123!', 'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('dashboard'));

        $this->actingAs($admin)->getJson(route('notifications.index'))
            ->assertOk()->assertJsonPath('unread_count', 1)->assertJsonPath('items.0.title', 'Có tài khoản mới đăng ký');
    }
}
