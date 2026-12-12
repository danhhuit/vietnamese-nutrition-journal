<?php

namespace Tests\Feature;

use App\Models\Dish;
use App\Models\Food;
use App\Models\FoodGroup;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AdminCatalogFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_foods_can_be_filtered_by_group_origin_and_calorie_range(): void
    {
        $admin = User::factory()->admin()->create();
        $grains = FoodGroup::create(['name_vi' => 'Ngũ cốc', 'slug' => 'ngu-coc']);
        $meats = FoodGroup::create(['name_vi' => 'Thịt', 'slug' => 'thit']);
        Food::factory()->create(['name' => 'Gạo lứt', 'food_group_id' => $grains->id, 'origin' => 'plant', 'calories' => 350]);
        Food::factory()->create(['name' => 'Bắp ngọt', 'food_group_id' => $grains->id, 'origin' => 'plant', 'calories' => 90]);
        Food::factory()->create(['name' => 'Thịt bò', 'food_group_id' => $meats->id, 'origin' => 'animal', 'calories' => 250]);

        $this->actingAs($admin)->get(route('admin.foods.index', [
            'food_group_id' => $grains->id, 'origin' => 'plant', 'min_calories' => 200, 'max_calories' => 400,
        ]))->assertOk()->assertSee('Gạo lứt')->assertDontSee('Bắp ngọt')->assertDontSee('Thịt bò');
        $this->get(route('admin.foods.index', ['max_calories' => 100]))
            ->assertOk()->assertSee('Bắp ngọt')->assertDontSee('Gạo lứt');
    }

    public function test_dishes_can_be_filtered_by_nutrition_flag_calories_and_restaurant(): void
    {
        $admin = User::factory()->admin()->create();
        $matching = Dish::factory()->create(['name' => 'Bún rau thanh đạm', 'calories' => 280, 'is_vegetarian' => true]);
        Dish::factory()->create(['name' => 'Gỏi rau không quán', 'calories' => 220, 'is_vegetarian' => true]);
        Dish::factory()->create(['name' => 'Cơm thịt nhiều năng lượng', 'calories' => 750, 'is_vegetarian' => false]);
        $restaurant = Restaurant::factory()->create();
        $matching->restaurants()->attach($restaurant, ['price' => 30000, 'is_available' => true]);

        $this->actingAs($admin)->get(route('admin.dishes.index', [
            'feature' => 'vegetarian', 'min_calories' => 250, 'max_calories' => 350, 'restaurant' => 'yes',
        ]))->assertOk()->assertSee('Bún rau thanh đạm')->assertDontSee('Gỏi rau không quán')->assertDontSee('Cơm thịt nhiều năng lượng');
        $this->get(route('admin.dishes.index', ['restaurant' => 'no']))
            ->assertOk()->assertSee('Gỏi rau không quán')->assertDontSee('Bún rau thanh đạm');
    }
}
