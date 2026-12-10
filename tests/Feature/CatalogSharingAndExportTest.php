<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Dish;
use App\Models\Food;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CatalogSharingAndExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_suggestions_prioritize_prefixes_and_mix_catalog_types(): void
    {
        $dish = Dish::factory()->create(['name' => 'Phở bò', 'normalized_name' => 'ph b`o']);
        Dish::factory()->create(['name' => 'Bánh phở', 'normalized_name' => 'banh pho']);
        $food = Food::factory()->create(['name' => 'Phở tươi', 'normalized_name' => 'pho tuoi']);
        $restaurant = Restaurant::factory()->create(['name' => 'Phở 196', 'normalized_name' => 'pho 196']);

        $this->getJson('/search/suggestions?q=p')->assertOk()->assertExactJson(['items' => []]);
        $this->getJson('/search/suggestions?q=pho')->assertOk()
            ->assertJsonCount(4, 'items')
            ->assertJsonFragment(['name' => $food->name])
            ->assertJsonFragment(['name' => $restaurant->name])
            ->assertJsonPath('items.3.name', 'Bánh phở');
        $this->getJson('/search/suggestions?q=ph%E1%BB%9F&type=dish')->assertOk()
            ->assertJsonCount(2, 'items')
            ->assertJsonPath('items.0.name', $dish->name);
        $this->getJson('/search/suggestions?q=%25%25')->assertOk()->assertExactJson(['items' => []]);
        $this->assertDatabaseCount('search_logs', 0);
        $this->get('/search?q=pho')->assertOk()->assertSeeInOrder(['Phở bò', 'Bánh phở'])->assertSee('Phở tươi');
    }

    public function test_favorite_count_is_shared_and_default_catalog_sort_uses_it(): void
    {
        $user = User::factory()->create();
        $dish = Dish::factory()->create(['name' => 'Zeta', 'normalized_name' => 'zeta']);
        Dish::factory()->create(['name' => 'Alfa', 'normalized_name' => 'alfa']);
        $restaurant = Restaurant::factory()->create();

        $this->actingAs($user)->postJson(route('favorites.toggle', ['dish', $dish]), ['favorite' => true])
            ->assertOk()->assertJsonPath('favorite_count', 1)->assertJsonPath('is_favorited', true);
        $this->postJson(route('favorites.toggle', ['dish', $dish]), ['favorite' => true])
            ->assertOk()->assertJsonPath('favorite_count', 1);
        $this->get(route('dishes.index'))->assertOk()->assertSeeInOrder(['Zeta', 'Alfa'])
            ->assertSee('aria-pressed="true"', false);
        $this->get(route('dishes.index', ['sort' => 'name_asc']))->assertSeeInOrder(['Alfa', 'Zeta']);
        $this->get(route('dishes.show', $dish))->assertOk()->assertSee('aria-pressed="true"', false);
        $this->postJson(route('favorites.toggle', ['dish', $dish]), ['favorite' => false])
            ->assertOk()->assertJsonPath('favorite_count', 0);
        $this->postJson(route('favorites.toggle', ['restaurant', $restaurant]), ['favorite' => true])
            ->assertOk()->assertJsonPath('favorite_count', 1);
        $this->get(route('favorites.index', ['type' => 'restaurant']))->assertOk()->assertSee($restaurant->name);
    }

    public function test_food_favorites_show_saved_state_and_can_be_removed_from_the_list(): void
    {
        $user = User::factory()->create();
        $food = Food::factory()->create();
        $toggle = route('favorites.toggle', ['food', $food]);

        $this->actingAs($user)->postJson($toggle, ['favorite' => true])
            ->assertOk()->assertJsonPath('is_favorited', true);
        $this->get(route('foods.show', $food))->assertOk()->assertSee('aria-pressed="true"', false);
        $this->get(route('favorites.index', ['type' => 'food']))->assertOk()->assertSee($food->name)->assertSee($toggle, false);

        $this->actingAs(User::factory()->create())->get(route('favorites.index', ['type' => 'food']))
            ->assertOk()->assertDontSee($food->name);

        $this->actingAs($user)->postJson($toggle, ['favorite' => false])
            ->assertOk()->assertJsonPath('is_favorited', false);
        $this->get(route('favorites.index', ['type' => 'food']))->assertOk()->assertDontSee($food->name);
        $this->get(route('foods.show', $food))->assertOk()->assertSee('aria-pressed="false"', false);
    }

    public function test_favorites_filter_by_category_and_name_and_paginate(): void
    {
        $user = User::factory()->create();
        $dishes = Dish::factory()->count(11)->sequence(fn ($sequence) => [
            'name' => 'Favorite Dish '.$sequence->index,
            'normalized_name' => 'favorite dish '.$sequence->index,
        ])->create();
        $restaurant = Restaurant::factory()->create(['name' => 'Separate restaurant']);
        foreach ($dishes->push($restaurant) as $item) {
            $user->favorites()->create([
                'favoritable_type' => $item->getMorphClass(),
                'favoritable_id' => $item->id,
            ]);
        }

        $this->actingAs($user)->get(route('favorites.index', ['q' => 'favorite dish']))
            ->assertOk()->assertSee('Favorite Dish 10')->assertDontSee('Separate restaurant')->assertSee('page=2');
        $this->get(route('favorites.index', ['q' => 'favorite dish', 'page' => 2]))
            ->assertOk()->assertSee('Favorite Dish 0')->assertDontSee('Favorite Dish 10');
        $this->get(route('favorites.index', ['type' => 'restaurant']))
            ->assertOk()->assertSee('Separate restaurant')->assertDontSee('Favorite Dish 10');
    }

    public function test_share_events_are_distinct_and_stats_can_be_enabled_without_changing_the_database(): void
    {
        $dish = Dish::factory()->create(['name' => 'Zeta', 'normalized_name' => 'zeta']);
        Dish::factory()->create(['name' => 'Alfa', 'normalized_name' => 'alfa']);
        $restaurant = Restaurant::factory()->create();

        $this->actingAs(User::factory()->create());
        $this->postJson("/dishes/{$dish->id}/share", ['channel' => 'native_pdf'])->assertNoContent();
        $this->postJson("/dishes/{$dish->id}/share", ['channel' => 'native_pdf'])->assertNoContent();
        $this->postJson("/dishes/{$dish->id}/share", ['channel' => 'download'])->assertUnprocessable();
        $this->postJson("/restaurants/{$restaurant->id}/share", ['channel' => 'copy_text'])->assertNoContent();
        $this->postJson("/restaurants/{$restaurant->id}/share", ['channel' => 'native_text'])->assertNoContent();
        $this->assertDatabaseHas('activity_logs', ['route_name' => 'catalog.share.event', 'action' => 'copy_text', 'ip_address' => null]);
        self::assertSame(3, ActivityLog::where('route_name', 'catalog.share.event')->count());

        $this->get(route('dishes.index', ['sort' => 'shares']))->assertOk()->assertSeeInOrder(['Alfa', 'Zeta']);
        config(['catalog_features.show_share_stats' => true]);
        $this->get(route('dishes.index', ['sort' => 'shares']))->assertOk()->assertSeeInOrder(['Zeta', 'Alfa'])
            ->assertSee('Lượt chia sẻ qua app');
    }

    public function test_dish_pdf_is_public_and_health_pdf_requires_the_current_users_profile(): void
    {
        $dish = Dish::factory()->create(['name' => 'Phở bò', 'serving_grams' => 300]);
        $this->get("/dishes/{$dish->id}/pdf?grams=150")->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')->assertDownload('dinh-duong-mon-'.$dish->id.'.pdf');
        $this->getJson("/dishes/{$dish->id}/pdf?grams=0")->assertUnprocessable();
        $this->get('/health-profile/pdf')->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->actingAs($user)->get('/health-profile/pdf')->assertNotFound();
        $user->healthProfile()->create([
            'birth_date' => '1998-01-01', 'gender' => 'female', 'height_cm' => 165,
            'weight_kg' => 65, 'activity_level' => 'moderate', 'goal' => 'maintain',
        ]);
        $response = $this->get('/health-profile/pdf');
        $response->assertOk()->assertDownload('ho-so-suc-khoe.pdf')->assertHeader('Content-Type', 'application/pdf');
        self::assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->actingAs(User::factory()->admin()->create())->get('/health-profile/pdf')->assertForbidden();
    }
}
