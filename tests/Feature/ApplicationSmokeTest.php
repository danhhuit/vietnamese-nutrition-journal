<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ApplicationSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_user_can_render_every_primary_application_module(): void
    {
        $this->seed();
        $user = User::where('email', 'user@dinhduong.test')->firstOrFail();
        $dish = Dish::firstOrFail();
        $restaurant = Restaurant::firstOrFail();

        foreach ([
            route('dashboard'), route('foods.index'), route('dishes.index'), route('dishes.show', $dish),
            route('restaurants.index'), route('restaurants.show', $restaurant), route('compare'),
            route('journal.index'), route('suggestions'), route('reports.index'), route('profile.edit'),
            route('health-profile.edit'), route('favorites.index'), route('about'),
        ] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }

        $this->actingAs($user)->get(route('reports.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_seeded_admin_can_render_all_administration_modules(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@dinhduong.test')->firstOrFail();

        foreach ([
            route('admin.dashboard'), route('admin.foods.index'), route('admin.foods.create'),
            route('admin.dishes.index'), route('admin.dishes.create'), route('admin.restaurants.index'),
            route('admin.restaurants.create'), route('admin.taxonomies.index'), route('admin.users.index'),
            route('admin.settings.index'), route('admin.system.index'), route('admin.activity.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_seeded_catalog_has_distinct_overviews_in_both_languages(): void
    {
        $this->seed();

        foreach (['vi', 'en'] as $locale) {
            $overviews = trans('catalog_overviews', [], $locale);
            $this->assertEqualsCanonicalizing(Dish::pluck('name')->all(), array_keys($overviews['dishes']));
            $this->assertEqualsCanonicalizing(Restaurant::pluck('name')->all(), array_keys($overviews['restaurants']));
            $this->assertCount(31, array_unique($overviews['dishes']));
            $this->assertCount(16, array_unique($overviews['restaurants']));
        }

        $dish = Dish::where('name', 'Bún mắm')->firstOrFail();
        $restaurant = Restaurant::where('name', 'Bánh Canh Cua Bà Ba')->firstOrFail();

        $this->withSession(['locale' => 'en'])->get(route('dishes.show', $dish))
            ->assertOk()->assertSee('Fermented fish noodle soup')->assertSee('flavored with fermented fish');
        $this->get(route('restaurants.show', $restaurant))
            ->assertOk()->assertSee('on Nguyen Bieu Street', false)
            ->assertSee('output=embed&amp;hl=en', false);
        $this->withSession(['locale' => 'vi'])->get(route('dishes.show', $dish))
            ->assertOk()->assertSee('cá lên men');
    }

    public function test_language_switch_updates_catalog_details_and_persists_for_signed_in_users(): void
    {
        $user = User::factory()->create(['locale' => 'vi']);
        $dish = Dish::factory()->create();
        $restaurant = Restaurant::factory()->create();
        $detail = route('dishes.show', $dish);

        $this->actingAs($user)->from($detail)->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect($detail);
        $this->assertSame('en', $user->fresh()->locale);
        $this->get($detail)->assertOk()->assertSee('lang="en"', false)->assertSee('Overview')
            ->assertSee('Reference ingredients');
        $this->get(route('restaurants.show', $restaurant))->assertOk()->assertSee('Opening hours');
        $this->get(route('favorites.index'))->assertOk()->assertSee('Search by name');

        $this->from($detail)->post(route('locale.update'), ['locale' => 'vi'])->assertRedirect($detail);
        $this->get($detail)->assertOk()->assertSee('lang="vi"', false)->assertSee('Tổng quan');
    }

    public function test_journal_and_calculator_follow_the_selected_language(): void
    {
        $this->seed();
        $user = User::where('email', 'user@dinhduong.test')->firstOrFail();
        $user->update(['locale' => 'en']);

        $this->actingAs($user)->get(route('journal.index'))->assertOk()
            ->assertSee('Nutrition journal')->assertSee('Breakfast')->assertSee('Beef pho')
            ->assertSee('Sodium')->assertSee('Add to journal')->assertSee('Water intake')
            ->assertDontSee('Thêm vào nhật ký')->assertDontSee('Bữa sáng');
        $this->get(route('calculator'))->assertOk()
            ->assertSee('BMI, BMR & TDEE calculator')->assertSee('Activity level')
            ->assertSee('Enter your details to see the results.')->assertDontSee('Tính nhu cầu');
        $this->post(route('calculator'), [
            'gender' => 'male', 'weight' => 60, 'height' => 170, 'age' => 25,
            'activity' => 'moderate', 'goal' => 'maintain',
        ])->assertOk()->assertSee('Estimated results')->assertSee('Normal')
            ->assertSee('Daily calorie target');

        $this->from(route('journal.index'))->post(route('locale.update'), ['locale' => 'vi'])
            ->assertRedirect(route('journal.index'));
        $this->get(route('journal.index'))->assertOk()->assertSee('Nhật ký dinh dưỡng')->assertSee('Bữa sáng');
        $this->get(route('calculator'))->assertOk()->assertSee('Tính nhu cầu');
    }

    public function test_profile_forms_use_the_selected_language(): void
    {
        $this->seed();
        $user = User::where('email', 'user@dinhduong.test')->firstOrFail();
        $user->update(['locale' => 'vi']);

        $this->actingAs($user)->get(route('profile.edit'))->assertOk()
            ->assertSee('Thông tin cá nhân')->assertSee('Đổi mật khẩu')->assertSee('Xóa tài khoản')
            ->assertDontSee('Profile Information')->assertDontSee('Current Password');
        $this->get(route('health-profile.edit'))->assertOk()
            ->assertSee('Sửa hồ sơ')->assertSee('Xóa hồ sơ')->assertSee('Xuất hồ sơ PDF')
            ->assertDontSee('Edit health profile')->assertDontSee('Export health profile PDF');

        $this->from(route('profile.edit'))->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('profile.edit'));
        $this->get(route('profile.edit'))->assertOk()
            ->assertSee('Profile Information')->assertSee('Update Password')->assertSee('Health profile')->assertSee('Settings');
        $this->get(route('health-profile.edit'))->assertOk()
            ->assertSee('Health profile & goals')->assertSee('Date of birth')
            ->assertSee('Allow notifications')->assertSee('Recalculate BMI/BMR/TDEE and save')
            ->assertDontSee('Ngày sinh');
    }

    public function test_english_preference_translates_primary_navigation(): void
    {
        $user = User::factory()->create(['locale' => 'en']);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dishes')
            ->assertSee('Today&#039;s nutrition overview', false);
    }
}
