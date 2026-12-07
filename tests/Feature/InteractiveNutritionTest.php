<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Food;
use App\Models\HealthProfile;
use App\Models\Restaurant;
use App\Models\User;
use App\Services\NutritionSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

final class InteractiveNutritionTest extends TestCase
{
    use RefreshDatabase;

    public function test_json_journal_favorite_and_water_flows_keep_current_state(): void
    {
        $user = User::factory()->create();
        $dish = Dish::factory()->create(['calories' => 420, 'protein_g' => 21, 'fat_g' => 11, 'carb_g' => 60]);
        $restaurant = Restaurant::factory()->create();
        $this->actingAs($user);

        $this->postJson(route('journal.store'), ['dish_id' => $dish->id, 'meal_type' => 'lunch', 'quantity' => 1, 'logged_on' => today()->toDateString()])
            ->assertCreated()->assertJsonPath('totals.calories', 420)->assertJsonPath('entry.meal_type', 'lunch')->assertJsonPath('is_favorited', false);
        $this->postJson(route('journal.water'), ['logged_on' => today()->toDateString(), 'amount_ml' => 250])
            ->assertOk()->assertJsonPath('water_total', 250);
        $this->deleteJson(route('journal.water.remove'), ['logged_on' => today()->toDateString()])
            ->assertOk()->assertJsonPath('water_total', 0);
        $this->postJson(route('favorites.toggle', ['restaurant', $restaurant->id]))
            ->assertOk()->assertJsonPath('is_favorited', true)->assertJsonPath('totals.calories', 420)->assertJsonPath('water_total', 0)->assertJsonStructure(['macro_percent' => ['protein', 'fat', 'carb'], 'warnings']);
        $this->postJson(route('favorites.toggle', ['restaurant', $restaurant->id]))
            ->assertOk()->assertJsonPath('is_favorited', false);
    }

    public function test_admin_dashboard_cache_is_invalidated_by_model_changes(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        self::assertTrue(Cache::has('admin.dashboard.stats'));
        User::factory()->create();
        self::assertFalse(Cache::has('admin.dashboard.stats'));
        $this->get(route('admin.dashboard'))->assertOk();
        $admin->dailyLogs()->create(['logged_on' => today()]);
        self::assertFalse(Cache::has('admin.dashboard.stats'));
        $this->get(route('admin.dashboard'))->assertOk();
        Food::factory()->create();
        self::assertFalse(Cache::has('admin.dashboard.stats'));
        $this->get(route('admin.dashboard'))->assertOk();
        HealthProfile::factory()->create();
        self::assertFalse(Cache::has('admin.dashboard.stats'));
    }

    public function test_english_nutrition_warning_and_pdf_labels(): void
    {
        app()->setLocale('en');
        $warnings = app(NutritionSummary::class)->warnings(['calories' => 2500, 'protein_g' => 0, 'fat_g' => 120, 'carb_g' => 0, 'sodium_mg' => 3000, 'sugar_g' => 100], 2000);
        self::assertStringContainsString('Sodium', collect($warnings)->pluck('message')->join(' '));
        $this->actingAs(User::factory()->create(['locale' => 'en']))->get(route('reports.pdf'))->assertOk();
        app()->setLocale('en');
        $view = view('reports.pdf', ['start' => now(), 'end' => now(), 'daysOnTarget' => 0, 'target' => 2000, 'daily' => collect(), 'macroTotals' => ['protein' => 0, 'fat' => 0, 'carb' => 0], 'topDishes' => collect(), 'topRestaurants' => collect()])->render();
        self::assertStringContainsString('Nutrition report', $view);
    }
}
