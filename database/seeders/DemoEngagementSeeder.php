<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Dish;
use App\Models\Food;
use App\Models\Restaurant;
use App\Models\SearchLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use LogicException;

/**
 * Synthetic, repeatable activity for local demonstrations. Never represents real users.
 */
final class DemoEngagementSeeder extends Seeder
{
    public const PASSWORD = 'NhatKyDemo@2026!';

    private const ACCOUNTS = [
        1 => ['Nguyễn Thị Lan', 'lan.nguyen@example.test'],
        2 => ['Trần Văn Minh', 'minh.tran@example.test'],
        3 => ['Lê Hoàng Anh', 'anh.le@example.test'],
        4 => ['Phạm Ngọc Mai', 'mai.pham@example.test'],
        5 => ['Võ Quốc Bảo', 'bao.vo@example.test'],
        6 => ['Đặng Thu Hà', 'ha.dang@example.test'],
        7 => ['Bùi Thanh Tùng', 'tung.bui@example.test'],
        8 => ['Đỗ Mỹ Linh', 'linh.do@example.test'],
        9 => ['Hồ Đức Long', 'long.ho@example.test'],
        10 => ['Nguyễn Khánh Vy', 'vy.nguyen@example.test'],
        11 => ['Trương Gia Huy', 'huy.truong@example.test'],
        12 => ['Phan Ngọc Hân', 'han.phan@example.test'],
        13 => ['Mai Tuấn Kiệt', 'kiet.mai@example.test'],
        14 => ['Dương Bảo Trâm', 'tram.duong@example.test'],
        15 => ['Lý Minh Khang', 'khang.ly@example.test'],
        16 => ['Cao Thị Hương', 'huong.cao@example.test'],
    ];

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new LogicException('Demo data cannot be seeded in production.');
        }

        $dishes = Dish::query()->orderBy('id')->get();
        $foods = Food::query()->orderBy('id')->get();
        $restaurants = Restaurant::query()->orderBy('id')->get();
        if ($dishes->isEmpty() || $foods->isEmpty() || $restaurants->isEmpty()) {
            throw new LogicException('Seed the catalog before demo engagement data.');
        }

        $restaurantByDish = DB::table('dish_restaurant')->pluck('restaurant_id', 'dish_id');
        $mealTypes = ['breakfast', 'lunch', 'dinner', 'snack'];

        foreach (['admin@dinhduong.test', 'user@dinhduong.test'] as $sampleEmail) {
            $sample = User::query()->where('email', $sampleEmail)->first();
            if ($sample && ! Hash::check(self::PASSWORD, $sample->password)) {
                $sample->update(['password' => self::PASSWORD]);
            }
        }

        for ($index = 0; $index <= 16; $index++) {
            [$name, $email] = self::ACCOUNTS[$index] ?? [null, 'user@dinhduong.test'];
            $user = User::query()->where('email', $email)->first();
            if ($index === 0 && ! $user) {
                continue;
            }
            if (! $user) {
                $legacyEmail = sprintf('demo-%02d@example.test', $index);
                $user = User::query()->where('email', $legacyEmail)->first();
                if ($user) {
                    $user->update(['name' => $name, 'email' => $email, 'password' => self::PASSWORD]);
                } else {
                    $user = User::factory()->create([
                        'name' => $name,
                        'email' => $email,
                        'password' => self::PASSWORD,
                        'email_verified_at' => now(),
                        'status' => $index % 7 === 0 ? 'locked' : 'active',
                    ]);
                }
            }
            if ($index > 0 && ! Hash::check(self::PASSWORD, $user->password)) {
                $user->update(['password' => self::PASSWORD]);
            }

            if ($index >= 1 && $index <= 12) {
                $user->healthProfile()->firstOrCreate([], [
                    'birth_date' => sprintf('%d-05-15', 1988 + $index),
                    'gender' => $index % 2 ? 'female' : 'male',
                    'height_cm' => 155 + $index,
                    'weight_kg' => 52 + $index,
                    'activity_level' => ['light', 'moderate', 'active'][$index % 3],
                    'goal' => ['maintain', 'lose', 'gain'][$index % 3],
                    'daily_calorie_target' => 1700 + $index * 75,
                    'protein_target_g' => 80 + $index * 3,
                    'fat_target_g' => 55 + $index,
                    'carb_target_g' => 200 + $index * 5,
                    'water_target_ml' => 1800 + $index * 50,
                ]);
            }

            foreach ($dishes->skip($index % 4)->take(4) as $dish) {
                $user->favorites()->firstOrCreate(['favoritable_type' => $dish->getMorphClass(), 'favoritable_id' => $dish->id]);
            }
            foreach ($foods->skip($index % 5)->take(2) as $food) {
                $user->favorites()->firstOrCreate(['favoritable_type' => $food->getMorphClass(), 'favoritable_id' => $food->id]);
            }
            $restaurant = $restaurants[$index % $restaurants->count()];
            $user->favorites()->firstOrCreate(['favoritable_type' => $restaurant->getMorphClass(), 'favoritable_id' => $restaurant->id]);

            for ($day = $index === 0 ? 1 : 0; $day < 28; $day++) {
                $date = today()->subDays($day)->toDateString();
                $log = $user->dailyLogs()->whereDate('logged_on', $date)->first()
                    ?? $user->dailyLogs()->create(['logged_on' => $date]);

                foreach ($mealTypes as $mealIndex => $mealType) {
                    $dish = $dishes[($index * 3 + $day + $mealIndex * 7) % $dishes->count()];
                    $log->entries()->firstOrCreate(['meal_type' => $mealType, 'source' => 'demo'], [
                        'dish_id' => $dish->id,
                        'restaurant_id' => $mealType === 'dinner' ? ($restaurantByDish[$dish->id] ?? null) : null,
                        'item_name' => $dish->name,
                        'quantity' => 1,
                        'serving_grams' => $dish->serving_grams,
                        'calories' => $dish->calories,
                        'protein_g' => $dish->protein_g,
                        'fat_g' => $dish->fat_g,
                        'carb_g' => $dish->carb_g,
                        'sodium_mg' => $dish->sodium_mg,
                        'sugar_g' => $dish->sugar_g,
                    ]);
                }

                $waterAmount = 1500 + (($index + $day) % 6) * 200;
                if (! $user->waterLogs()->whereDate('logged_on', $date)->where('amount_ml', $waterAmount)->exists()) {
                    $user->waterLogs()->create(['logged_on' => $date, 'amount_ml' => $waterAmount]);
                }
                if ($day % 7 === 0) {
                    if (! $user->weightEntries()->whereDate('recorded_on', $date)->exists()) {
                        $user->weightEntries()->create(['recorded_on' => $date, 'weight_kg' => round(52 + $index + $day * .02, 2)]);
                    }
                }
            }

            foreach (['Phở bò', 'Bún bò Huế', 'Cơm tấm', 'Bánh mì'] as $query) {
                SearchLog::query()->firstOrCreate(
                    ['user_id' => $user->id, 'query' => '[DEMO] '.$query],
                    ['results_count' => 1 + $index % 4],
                );
            }
            foreach (['/demo/catalog', '/demo/journal'] as $path) {
                $event = ActivityLog::query()->firstOrCreate([
                    'user_id' => $user->id,
                    'action' => 'demo',
                    'route_name' => 'demo.seed',
                    'path' => $path,
                ], ['status_code' => 200]);
                if ($event->wasRecentlyCreated) {
                    $event->forceFill(['created_at' => today()->subDays($index % 14), 'updated_at' => today()->subDays($index % 14)])->save();
                }
            }
        }

        Cache::forget('admin.dashboard.stats');
    }
}
