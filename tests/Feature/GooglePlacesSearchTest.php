<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class GooglePlacesSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_explains_configuration_when_api_key_is_missing(): void
    {
        config(['services.google_places.key' => null]);

        $this->get(route('restaurants.google'))
            ->assertOk()
            ->assertSee('GOOGLE_PLACES_API_KEY');
    }

    public function test_it_requires_location_before_searching_google_places(): void
    {
        config(['services.google_places.key' => 'test-key']);
        Http::fake();

        $this->get(route('restaurants.google'))
            ->assertOk()
            ->assertSee('Cần vị trí của bạn')
            ->assertSee('Dùng vị trí hiện tại');

        Http::assertNothingSent();
    }

    public function test_it_finds_nearby_restaurants_from_the_users_location(): void
    {
        config(['services.google_places.key' => 'test-key']);
        Http::fake([
            'places.googleapis.com/*' => Http::response([
                'places' => [[
                    'id' => 'ChIJ-nearby',
                    'displayName' => ['text' => 'Quán chay gần đây'],
                    'formattedAddress' => '10 Nguyễn Huệ, TP. Hồ Chí Minh',
                    'location' => ['latitude' => 10.77695, 'longitude' => 106.70098],
                    'googleMapsUri' => 'https://maps.google.com/?cid=nearby',
                    'rating' => 4.6,
                    'userRatingCount' => 321,
                    'regularOpeningHours' => ['openNow' => true],
                    'nationalPhoneNumber' => '0901 234 567',
                    'websiteUri' => 'https://example.test',
                    'primaryTypeDisplayName' => ['text' => 'Nhà hàng chay'],
                ]],
            ]),
        ]);

        $this->get(route('restaurants.google', [
            'latitude' => 10.7769,
            'longitude' => 106.7009,
            'radius' => 1500,
            'preference' => 'vegetarian',
        ]))->assertOk()
            ->assertSee('Quán chay gần đây')
            ->assertSee('4.6')
            ->assertSee('Đang mở cửa');

        Http::assertSent(function ($request): bool {
            return $request->url() === 'https://places.googleapis.com/v1/places:searchNearby'
                && $request['includedTypes'] === ['vegetarian_restaurant', 'vegan_restaurant']
                && $request['rankPreference'] === 'DISTANCE'
                && data_get($request->data(), 'locationRestriction.circle.center.latitude') === 10.7769;
        });

        $this->assertDatabaseCount('restaurants', 0);
    }

    public function test_permission_denied_is_shown_as_a_helpful_message_instead_of_a_server_error(): void
    {
        config(['services.google_places.key' => 'restricted-test-key']);
        Http::fake([
            'places.googleapis.com/*' => Http::response([
                'error' => [
                    'code' => 403,
                    'message' => 'The caller does not have permission',
                    'status' => 'PERMISSION_DENIED',
                ],
            ], 403),
        ]);

        $this->get(route('restaurants.google', [
            'latitude' => 10.8268,
            'longitude' => 106.6025,
            'radius' => 2000,
            'preference' => 'vietnamese',
        ]))->assertOk()
            ->assertSee('Google Places từ chối quyền truy cập')
            ->assertDontSee('Internal Server Error');
    }
}
