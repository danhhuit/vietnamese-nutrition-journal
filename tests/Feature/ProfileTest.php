<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_user_account_menu_links_health_profile_and_settings_separately(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response
            ->assertOk()
            ->assertSeeInOrder([
                'Xin chào, '.$user->name,
                'Hồ sơ sức khỏe cá nhân',
                'Cài đặt',
                'Đăng xuất',
            ])
            ->assertSee('href="'.route('health-profile.edit').'"', false)
            ->assertDontSee('Dinh dưỡng & tiện ích')
            ->assertDontSee('Ngôn ngữ &amp; giao diện', false);

        $response->assertSee('data-nav-tools', false)
            ->assertSee('aria-label="Yêu thích"', false)
            ->assertSee('aria-label="Cập nhật vị trí"', false);

        self::assertSame(1, substr_count($response->getContent(), route('favorites.index')));
    }

    public function test_admin_profile_hides_user_nutrition_and_interface_setting_sections(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('profile.edit'));

        $response
            ->assertOk()
            ->assertDontSee('Dinh dưỡng & tiện ích')
            ->assertDontSee(route('health-profile.edit'), false)
            ->assertDontSee('Ngôn ngữ &amp; giao diện', false)
            ->assertDontSee(route('favorites.index'), false);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
