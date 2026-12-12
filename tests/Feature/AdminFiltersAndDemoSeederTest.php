<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\DailyLog;
use App\Models\Dish;
use App\Models\Favorite;
use App\Models\FoodLogEntry;
use App\Models\HealthProfile;
use App\Models\Restaurant;
use App\Models\SearchLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoEngagementSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

final class AdminFiltersAndDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_filters_by_actor_action_result_and_date(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();
        $record = static function (User $user, string $action, string $path, int $status, string $date): void {
            ActivityLog::create(['user_id' => $user->id, 'action' => $action, 'path' => $path, 'status_code' => $status])
                ->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
        };
        $record($other, 'demo', '/demo/target', 200, '2026-12-11 10:00:00');
        $record($other, 'update', '/demo/wrong-action', 200, '2026-12-11 10:00:00');
        $record($other, 'demo', '/demo/wrong-status', 500, '2026-12-11 10:00:00');
        $record($other, 'demo', '/demo/wrong-date', 200, '2026-11-01 10:00:00');
        $record($admin, 'delete', '/admin/unrelated', 302, '2026-11-01 10:00:00');

        $this->actingAs($admin)->get(route('admin.activity.index', [
            'user_id' => $other->id,
            'actor' => $other->email,
            'action' => 'demo',
            'status_code' => 200,
            'from' => '2026-12-01',
            'to' => '2026-12-31',
        ]))->assertOk()->assertSee('/demo/target')
            ->assertDontSee('/demo/wrong-action')->assertDontSee('/demo/wrong-status')
            ->assertDontSee('/demo/wrong-date')->assertDontSee('/admin/unrelated');
        $this->get(route('admin.activity.index', ['to' => '2026-11-30']))
            ->assertOk()->assertSee('/demo/wrong-date')->assertDontSee('/demo/target');
    }

    public function test_user_filters_by_role_status_and_health_profile(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Quản trị thử nghiệm']);
        $matching = User::factory()->create(['name' => 'Người có hồ sơ', 'status' => 'locked']);
        HealthProfile::factory()->create(['user_id' => $matching->id]);
        User::factory()->create(['name' => 'Người chưa có hồ sơ', 'status' => 'locked']);

        $this->actingAs($admin)->get(route('admin.users.index', [
            'role' => 'user', 'status' => 'locked', 'profile' => 'yes',
        ]))->assertOk()->assertSee('Người có hồ sơ')->assertDontSee('Người chưa có hồ sơ')->assertDontSee($admin->email);
    }

    public function test_restaurant_filters_by_area_price_and_menu(): void
    {
        $admin = User::factory()->admin()->create();
        $matching = Restaurant::factory()->create(['name' => 'Quán Bình An', 'area' => 'Quận 1', 'price_level' => 'budget']);
        $matching->dishes()->attach(Dish::factory()->create(), ['price' => 30000, 'is_available' => true]);
        Restaurant::factory()->create(['name' => 'Quán Không Món', 'area' => 'Quận 1', 'price_level' => 'budget']);
        Restaurant::factory()->create(['name' => 'Quán Khu Khác', 'area' => 'Quận 3', 'price_level' => 'premium']);

        $this->actingAs($admin)->get(route('admin.restaurants.index', [
            'area' => 'Quận 1', 'price_level' => 'budget', 'menu' => 'yes',
        ]))->assertOk()->assertSee('Quán Bình An')->assertDontSee('Quán Không Món')->assertDontSee('Quán Khu Khác');
        $this->get(route('admin.restaurants.index', ['menu' => 'no']))
            ->assertOk()->assertSee('Quán Không Món')->assertDontSee('Quán Bình An');
    }

    public function test_demo_seeder_adds_labeled_interactions_and_can_run_twice(): void
    {
        $legacy = User::factory()->create(['name' => 'Demo 01 · dữ liệu mô phỏng', 'email' => 'demo-01@example.test']);
        $this->seed(DatabaseSeeder::class);

        self::assertSame(16, User::where('email', 'like', '%@example.test')->count());
        $lan = User::where('email', 'lan.nguyen@example.test')->firstOrFail();
        self::assertSame($legacy->id, $lan->id);
        self::assertSame('Nguyễn Thị Lan', $lan->name);
        self::assertTrue(Hash::check('NhatKyDemo@2026!', $lan->password));
        self::assertTrue(Hash::check('NhatKyDemo@2026!', User::where('email', 'admin@dinhduong.test')->firstOrFail()->password));
        self::assertTrue(Hash::check('NhatKyDemo@2026!', User::where('email', 'user@dinhduong.test')->firstOrFail()->password));
        self::assertFalse(User::where('email', 'demo-01@example.test')->exists());
        self::assertGreaterThanOrEqual(200, DailyLog::count());
        self::assertGreaterThanOrEqual(600, FoodLogEntry::where('source', 'demo')->count());
        self::assertGreaterThanOrEqual(30, Favorite::count());
        self::assertGreaterThanOrEqual(30, SearchLog::where('query', 'like', '[DEMO]%')->count());
        self::assertGreaterThanOrEqual(20, ActivityLog::where('action', 'demo')->count());
        $sampleUser = User::where('email', 'user@dinhduong.test')->firstOrFail();
        self::assertGreaterThanOrEqual(27, $sampleUser->dailyLogs()->count());
        self::assertGreaterThanOrEqual(27, $sampleUser->waterLogs()->count());
        $this->actingAs($sampleUser)->get(route('reports.index', [
            'start' => today()->subDays(27)->toDateString(), 'end' => today()->toDateString(),
        ]))->assertOk()->assertSee('lần ghi món mô phỏng');
        $this->get(route('journal.index', ['date' => today()->subDay()->toDateString()]))
            ->assertOk()->assertSee('Dữ liệu demo');
        $admin = User::where('email', 'admin@dinhduong.test')->firstOrFail();
        Cache::put('admin.dashboard.stats', ['users' => 1], now()->addMinutes(30));
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()->assertSee('Dữ liệu mô phỏng đang được hiển thị');

        $before = [User::count(), DailyLog::count(), FoodLogEntry::count(), Favorite::count(), SearchLog::count(), ActivityLog::count()];
        $lan->update(['password' => 'ChangedDemoPassword123!']);
        $this->seed(DemoEngagementSeeder::class);
        self::assertSame($before, [User::count(), DailyLog::count(), FoodLogEntry::count(), Favorite::count(), SearchLog::count(), ActivityLog::count()]);
        self::assertTrue(Hash::check('ChangedDemoPassword123!', $lan->fresh()->password));
    }
}
