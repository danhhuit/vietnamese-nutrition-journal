<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\PermissionGroup;
use App\Models\Restaurant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class InterfaceAndOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_catalog_permission_group(): void
    {
        $admin = User::factory()->admin()->create();
        $groups = route('admin.permission-groups.index');

        $this->actingAs($admin)->get($groups)->assertOk()
            ->assertSee('value="manage_catalog"', false)->assertSee('Quản lý danh mục');
        $this->from($groups)->post(route('admin.permission-groups.store'), [
            'name' => 'Biên tập danh mục', 'permissions' => ['manage_catalog'],
        ])->assertRedirect($groups)->assertSessionHasNoErrors();

        $group = PermissionGroup::where('name', 'Biên tập danh mục')->firstOrFail();
        self::assertSame(['manage_catalog'], $group->permissions);
        $editor = User::factory()->create(['permission_group_id' => $group->id]);
        $this->actingAs($editor)->get(route('admin.dishes.index'))->assertOk();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->post(route('admin.permission-groups.store'), [
            'name' => 'Nhóm khác', 'permissions' => ['manage_users'],
        ])->assertForbidden();
    }

    public function test_catalogs_show_result_counts_and_support_sorting(): void
    {
        Dish::factory()->create(['name' => 'Món ít năng lượng', 'normalized_name' => 'mon it nang luong', 'calories' => 100]);
        Dish::factory()->create(['name' => 'Món nhiều năng lượng', 'normalized_name' => 'mon nhieu nang luong', 'calories' => 700]);
        Restaurant::factory()->create(['name' => 'Quán A', 'normalized_name' => 'quan a']);

        $this->get(route('dishes.index', ['sort' => 'calories_desc']))
            ->assertOk()->assertSee('2 kết quả')
            ->assertSeeInOrder(['Món nhiều năng lượng', 'Món ít năng lượng']);
        $this->get(route('restaurants.index', ['sort' => 'name_asc']))
            ->assertOk()->assertSee('1 kết quả');
    }

    public function test_guest_language_selection_translates_catalog_heading(): void
    {
        $this->post(route('locale.update'), ['locale' => 'en'])->assertRedirect();
        $this->get(route('foods.index'))->assertOk()->assertSee('Food lookup');
    }

    public function test_admin_navigation_is_rendered_and_not_leaked_as_blade_source(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee("@include('admin._nav')")
            ->assertSee('data-admin-navigation', false);
    }

    public function test_maintenance_mode_blocks_users_but_keeps_admin_access(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();
        Setting::create(['key' => 'maintenance_enabled', 'label' => 'Bảo trì', 'value' => '1', 'type' => 'boolean']);
        Setting::create(['key' => 'maintenance_message', 'label' => 'Thông báo', 'value' => 'Hệ thống đang nâng cấp.', 'type' => 'text']);

        $this->actingAs($user)->get(route('dashboard'))->assertStatus(503)->assertSee('Hệ thống đang nâng cấp.');
        $this->actingAs($admin)->get(route('admin.system.index'))->assertOk();
    }

    public function test_admin_can_log_in_while_maintenance_mode_is_enabled(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'maintenance-admin@example.test',
            'password' => 'AdminPassword123!',
        ]);
        Setting::create(['key' => 'maintenance_enabled', 'label' => 'Bảo trì', 'value' => '1', 'type' => 'boolean']);

        $this->get(route('admin.system.index'))->assertRedirect(route('login.admin'));
        $this->get(route('login.admin'))->assertOk();
        $this->post(route('login.admin.store'), [
            'email' => $admin->email,
            'password' => 'AdminPassword123!',
        ])->assertRedirect(route('admin.system.index'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.system.index'))->assertOk();
    }

    public function test_user_cards_have_individual_expand_controls(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(2)->create();

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('data-user-card', false)
            ->assertSee('data-user-card-toggle', false);
    }

    public function test_failed_login_message_is_translated_in_vietnamese(): void
    {
        $this->from(route('login'))->post(route('login'), [
            'email' => 'missing@example.test',
            'password' => 'incorrect-password',
        ])->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Thông tin đăng nhập không chính xác.')
            ->assertDontSee('auth.failed');
    }

    public function test_home_page_contains_featured_restaurant_and_dish_carousels(): void
    {
        Restaurant::factory()->create(['name' => 'Bún Bò Huế Cô Như', 'normalized_name' => 'bun bo hue co nhu']);
        Dish::factory()->create(['name' => 'Phở bò', 'normalized_name' => 'pho bo']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Quán ăn nổi bật')
            ->assertSee('Món Việt được yêu thích')
            ->assertSee('Bún Bò Huế Cô Như')
            ->assertSee('Phở bò');
    }

    public function test_home_carousels_render_all_locally_supplied_food_and_restaurant_images(): void
    {
        Restaurant::factory()->count(7)->create();
        Dish::factory()->count(12)->create();

        $response = $this->get(route('home'))->assertOk();

        foreach ([
            'banh-trang-nuong.jpg', 'banh-mi.jpg', 'pho-bo.jpg', 'bun-thit-nuong.jpg',
            'bun-dau-mam-tom.jpg', 'banh-xeo.jpg', 'banh-tet.jpg', 'banh-cuon.jpg',
            'banh-canh.jpg', 'banh-khot.jpg', 'bun-bo.jpg', 'bun-mam.jpg',
            'bun-bo-hue-co-nhu.jpg', 'quan-an-duong-pho.jpg', 'banh-cuon-tay-ho.jpg',
            'banh-xeo-46a.jpg', 'bo-kho-ganh.jpg', 'com-tam-ba-ghien.jpg', 'pho-196.jpg',
        ] as $image) {
            self::assertFileExists(public_path('images/slides/'.$image));
            $response->assertSee('/images/slides/'.$image, false);
        }
    }

    public function test_admin_can_create_and_restore_a_json_backup(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        Setting::create(['key' => 'sample_setting', 'label' => 'Mẫu', 'value' => 'before', 'type' => 'text']);

        $this->actingAs($admin)->post(route('admin.system.backup'))->assertRedirect();
        $backupPath = collect(Storage::disk('local')->files('backups'))->firstOrFail();
        Setting::where('key', 'sample_setting')->update(['value' => 'after']);

        $upload = UploadedFile::fake()->createWithContent('backup.json', Storage::disk('local')->get($backupPath));
        $this->actingAs($admin)->post(route('admin.system.restore'), ['backup' => $upload, 'confirmation' => 'RESTORE'])->assertRedirect();

        self::assertSame('before', Setting::where('key', 'sample_setting')->value('value'));
    }
}
