<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

final class GooglePlacesService
{
    private const NEARBY_ENDPOINT = 'https://places.googleapis.com/v1/places:searchNearby';

    private const NEARBY_FIELD_MASK = 'places.id,places.displayName,places.formattedAddress,places.location,places.googleMapsUri,places.rating,places.userRatingCount,places.priceLevel,places.regularOpeningHours,places.nationalPhoneNumber,places.websiteUri,places.primaryTypeDisplayName,places.businessStatus';

    /**
     * Search results are displayed immediately and are never persisted.
     *
     * @return array{places: list<array<string, mixed>>}
     */
    public function nearby(float $latitude, float $longitude, int $radius, string $preference, ?string $dish = null): array
    {
        $key = (string) config('services.google_places.key');
        if ($key === '') {
            return ['places' => []];
        }

        $types = match ($preference) {
            'vegetarian' => ['vegetarian_restaurant', 'vegan_restaurant'],
            'healthy' => ['salad_shop', 'vegetarian_restaurant', 'vegan_restaurant'],
            'seafood' => ['seafood_restaurant'],
            'all' => ['restaurant'],
            default => ['vietnamese_restaurant'],
        };
        $payload = [
            'includedTypes' => $types,
            'maxResultCount' => 20,
            'rankPreference' => 'DISTANCE',
            'languageCode' => app()->getLocale() === 'en' ? 'en' : 'vi',
            'regionCode' => 'VN',
            'locationRestriction' => [
                'circle' => [
                    'center' => ['latitude' => $latitude, 'longitude' => $longitude],
                    'radius' => (float) $radius,
                ],
            ],
        ];

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-Goog-Api-Key' => $key,
                    'X-Goog-FieldMask' => self::NEARBY_FIELD_MASK,
                ])
                ->timeout(10)
                ->retry(
                    times: 2,
                    sleepMilliseconds: 200,
                    when: static fn (Throwable $exception): bool => $exception instanceof ConnectionException
                        || ($exception instanceof RequestException && $exception->response->serverError()),
                    throw: false,
                )
                ->post(self::NEARBY_ENDPOINT, $payload);
        } catch (ConnectionException $exception) {
            throw new RuntimeException(__('Không thể kết nối Google Places. Vui lòng thử lại sau.'), previous: $exception);
        }

        if (! $response->successful()) {
            $apiStatus = (string) $response->json('error.status', 'UNKNOWN');
            report(new RuntimeException("Google Nearby Search response {$response->status()} ({$apiStatus})"));

            throw new RuntimeException(match ($apiStatus) {
                'PERMISSION_DENIED' => __('Google Places từ chối quyền truy cập. Hãy kiểm tra Billing, bật Places API (New), giới hạn API và IP được phép của API key.'),
                'RESOURCE_EXHAUSTED' => __('Google Places đã hết hạn mức truy vấn. Hãy kiểm tra quota và Billing trong Google Cloud.'),
                'INVALID_ARGUMENT' => __('Yêu cầu tìm kiếm chưa hợp lệ. Hãy chọn lại vị trí và bán kính.'),
                'UNAVAILABLE' => __('Google Places đang tạm thời gián đoạn. Vui lòng thử lại sau.'),
                default => __('Google Places tạm thời không khả dụng.'),
            });
        }

        $places = collect($response->json('places', []))->map(function (array $place) use ($latitude, $longitude): array {
            $placeLatitude = data_get($place, 'location.latitude');
            $placeLongitude = data_get($place, 'location.longitude');

            return [
                'id' => (string) ($place['id'] ?? ''),
                'name' => (string) data_get($place, 'displayName.text', ''),
                'address' => (string) ($place['formattedAddress'] ?? ''),
                'maps_url' => $this->safeHttpsUrl($place['googleMapsUri'] ?? null),
                'rating' => isset($place['rating']) ? (float) $place['rating'] : null,
                'rating_count' => isset($place['userRatingCount']) ? (int) $place['userRatingCount'] : null,
                'price_level' => match ($place['priceLevel'] ?? null) {
                    'PRICE_LEVEL_FREE' => __('Miễn phí'),
                    'PRICE_LEVEL_INEXPENSIVE' => __('Bình dân'),
                    'PRICE_LEVEL_MODERATE' => __('Trung bình'),
                    'PRICE_LEVEL_EXPENSIVE' => __('Cao cấp'),
                    'PRICE_LEVEL_VERY_EXPENSIVE' => __('Rất cao'),
                    default => null,
                },
                'open_now' => data_get($place, 'regularOpeningHours.openNow'),
                'phone' => $place['nationalPhoneNumber'] ?? null,
                'website' => $this->safeHttpsUrl($place['websiteUri'] ?? null),
                'type' => data_get($place, 'primaryTypeDisplayName.text'),
                'business_status' => $place['businessStatus'] ?? null,
                'distance_m' => is_numeric($placeLatitude) && is_numeric($placeLongitude)
                    ? (int) round($this->distanceInMeters($latitude, $longitude, (float) $placeLatitude, (float) $placeLongitude))
                    : null,
            ];
        })->filter(fn (array $place): bool => $place['id'] !== '' && $place['name'] !== '')->values()->all();

        return ['places' => $places];
    }

    private function distanceInMeters(float $fromLat, float $fromLng, float $toLat, float $toLng): float
    {
        $earthRadius = 6371000;
        $latDelta = deg2rad($toLat - $fromLat);
        $lngDelta = deg2rad($toLng - $fromLng);
        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($fromLat)) * cos(deg2rad($toLat)) * sin($lngDelta / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function safeHttpsUrl(mixed $value): ?string
    {
        if (! is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        return parse_url($value, PHP_URL_SCHEME) === 'https' ? $value : null;
    }
}
