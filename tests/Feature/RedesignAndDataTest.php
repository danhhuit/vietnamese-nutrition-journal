<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Dish;
use App\Models\Food;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class RedesignAndDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_food_has_traceable_2017_values_and_restaurants_have_real_address_sources(): void
    {
        $this->seed();

        $sweetPotato = Food::where('name', 'Khoai lang')->firstOrFail();
        self::assertGreaterThanOrEqual(50, Food::count());
        self::assertSame(124.0, (float) $sweetPotato->calories);
        self::assertStringContainsString('02008', $sweetPotato->source);
        self::assertSame(112.0, (float) Food::where('name', 'Bún tươi')->firstOrFail()->calories);
        self::assertSame(46, Food::query()->where('source', 'like', '%2017%')->count());
        self::assertSame(16, Restaurant::count());
        self::assertSame('84 Đặng Văn Ngữ, Phú Nhuận, TP. Hồ Chí Minh', Restaurant::where('name', 'Cơm Tấm Ba Ghiền')->firstOrFail()->address);
        self::assertTrue(Restaurant::query()->whereNull('source_url')->doesntExist());
        self::assertTrue(Restaurant::query()->whereNotNull('latitude')->doesntExist());
    }

    public function test_catalog_uses_saved_photos_and_labels_the_fallback(): void
    {
        $dish = Dish::factory()->create(['name' => 'Phở bò', 'image_url' => 'https://example.com/pho.jpg']);
        $restaurant = Restaurant::factory()->create(['image_url' => 'https://example.com/restaurant.jpg']);
        $unpictured = Restaurant::factory()->create(['image_url' => null]);

        $this->get(route('dishes.index'))->assertOk()->assertSee('src="https://example.com/pho.jpg"', false);
        $this->get(route('dishes.show', $dish))->assertOk()->assertSee('src="https://example.com/pho.jpg"', false);
        $this->get(route('restaurants.index'))->assertOk()->assertSee('src="https://example.com/restaurant.jpg"', false);
        $this->get(route('restaurants.show', $restaurant))->assertOk()->assertSee('src="https://example.com/restaurant.jpg"', false);
        $this->get(route('restaurants.show', $unpictured))->assertOk()
            ->assertSee('images/slides/quan-an-duong-pho.jpg')
            ->assertSee('Ảnh minh họa');
    }

    public function test_legacy_group_membership_grants_no_admin_access_and_admin_requests_are_audited(): void
    {
        $groupId = DB::table('permission_groups')->insertGetId([
            'name' => 'Nhóm cũ',
            'permissions' => json_encode(['manage_users', 'manage_system', 'manage_catalog', 'view_activity']),
        ]);
        $user = User::factory()->create();
        $user->forceFill(['permission_group_id' => $groupId])->save();

        $this->post(route('login.admin.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk();
        foreach (['admin.dashboard', 'admin.users.index', 'admin.activity.index', 'admin.dishes.index', 'admin.settings.index'] as $route) {
            $this->get(route($route))->assertForbidden();
        }
        $admin = User::factory()->admin()->create();
        $this->patch(route('admin.users.toggle-status', $admin))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.activity.index'))->assertOk();
        self::assertTrue(ActivityLog::where('user_id', $admin->id)->where('route_name', 'admin.activity.index')->exists());
    }

    public function test_guest_can_switch_language(): void
    {
        $this->post(route('locale.update'), ['locale' => 'en'])->assertRedirect();
        $this->get(route('home'))->assertSee('Vietnamese Nutrition');
    }
}
