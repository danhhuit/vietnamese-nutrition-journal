<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

final class GeoapifyPlacesService
{
    private const PLACES_ENDPOINT = 'https://api.geoapify.com/v2/places';

    /**
     * Search results are displayed immediately and are never persisted.
     *
     * @return array{places: list<array<string, mixed>>}
     */
    public function nearby(float $latitude, float $longitude, int $radius, string $preference, ?string $dish = null): array
    {
        $key = (string) config('services.geoapify.key');
        if ($key === '') {
            return ['places' => []];
        }

        [$categories, $conditions] = $this->filtersFor($preference);
        $query = [
            'categories' => $categories,
            'filter' => "circle:{$longitude},{$latitude},{$radius}",
            'bias' => "proximity:{$longitude},{$latitude}",
            'limit' => 20,
            'lang' => app()->getLocale() === 'en' ? 'en' : 'vi',
            'apiKey' => $key,
        ];

        if ($conditions !== null) {
            $query['conditions'] = $conditions;
        }
        if ($dish !== null && trim($dish) !== '') {
            $query['name'] = trim($dish);
        }

        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->retry(
                    times: 2,
                    sleepMilliseconds: 200,
                    when: static fn (Throwable $exception): bool => $exception instanceof ConnectionException
                        || ($exception instanceof RequestException && $exception->response->serverError()),
                    throw: false,
                )
                ->get(self::PLACES_ENDPOINT, $query);
        } catch (ConnectionException $exception) {
            throw new RuntimeException(__('Không thể kết nối Geoapify. Vui lòng thử lại sau.'), previous: $exception);
        }

        if (! $response->successful()) {
            report(new RuntimeException("Geoapify Places response {$response->status()}"));

            throw new RuntimeException(match ($response->status()) {
                401, 403 => __('Geoapify từ chối API key. Hãy kiểm tra GEOAPIFY_API_KEY và giới hạn truy cập của key.'),
                429 => __('Geoapify đã hết hạn mức truy vấn trong ngày. Vui lòng thử lại sau hoặc kiểm tra gói dịch vụ.'),
                400, 422 => __('Yêu cầu tìm kiếm chưa hợp lệ. Hãy chọn lại vị trí và bán kính.'),
                default => __('Geoapify tạm thời không khả dụng.'),
            });
        }

        $places = collect($response->json('features', []))->map(function (array $feature) use ($latitude, $longitude): array {
            $properties = is_array($feature['properties'] ?? null) ? $feature['properties'] : [];
            $placeLatitude = $properties['lat'] ?? data_get($feature, 'geometry.coordinates.1');
            $placeLongitude = $properties['lon'] ?? data_get($feature, 'geometry.coordinates.0');
            $name = $properties['name'] ?? $properties['address_line1'] ?? null;
            $categories = is_array($properties['categories'] ?? null) ? $properties['categories'] : [];

            return [
                'id' => (string) ($properties['place_id'] ?? ''),
                'name' => is_string($name) ? $name : '',
                'address' => (string) ($properties['formatted'] ?? $properties['address_line2'] ?? ''),
                'maps_url' => $this->openStreetMapUrl($placeLatitude, $placeLongitude),
                'rating' => null,
                'rating_count' => null,
                'price_level' => null,
                'open_now' => null,
                'phone' => $this->firstString([
                    data_get($properties, 'contact.phone'),
                    data_get($properties, 'datasource.raw.phone'),
                    data_get($properties, 'datasource.raw.contact:phone'),
                ]),
                'website' => $this->safeWebUrl($this->firstString([
                    $properties['website'] ?? null,
                    data_get($properties, 'contact.website'),
                    data_get($properties, 'datasource.raw.website'),
                ])),
                'type' => $this->displayType($categories),
                'business_status' => null,
                'distance_m' => is_numeric($properties['distance'] ?? null)
                    ? (int) round((float) $properties['distance'])
                    : (is_numeric($placeLatitude) && is_numeric($placeLongitude)
                        ? (int) round($this->distanceInMeters($latitude, $longitude, (float) $placeLatitude, (float) $placeLongitude))
                        : null),
            ];
        })->filter(fn (array $place): bool => $place['id'] !== '' && $place['name'] !== '')->values()->all();

        return ['places' => $places];
    }

    /** @return array{string, string|null} */
    private function filtersFor(string $preference): array
    {
        return match ($preference) {
            'vietnamese' => ['catering.restaurant.vietnamese', null],
            'vegetarian' => ['catering.restaurant', 'vegetarian'],
            'healthy' => ['catering.restaurant,catering.cafe', 'vegetarian,organic'],
            'seafood' => ['catering.restaurant.seafood', null],
            default => ['catering.restaurant,catering.cafe,catering.fast_food', null],
        };
    }

    /** @param list<mixed> $values */
    private function firstString(array $values): ?string
    {
        foreach ($values as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    /** @param list<mixed> $categories */
    private function displayType(array $categories): string
    {
        if (in_array('catering.restaurant.vietnamese', $categories, true)) {
            return __('Nhà hàng Việt Nam');
        }
        if (in_array('catering.restaurant.seafood', $categories, true)) {
            return __('Nhà hàng hải sản');
        }
        if (in_array('catering.cafe', $categories, true)) {
            return __('Quán cà phê');
        }
        if (in_array('catering.fast_food', $categories, true)) {
            return __('Quán ăn nhanh');
        }

        return __('Nhà hàng');
    }

    private function openStreetMapUrl(mixed $latitude, mixed $longitude): ?string
    {
        if (! is_numeric($latitude) || ! is_numeric($longitude)) {
            return null;
        }

        $lat = (float) $latitude;
        $lon = (float) $longitude;

        return "https://www.openstreetmap.org/?mlat={$lat}&mlon={$lon}#map=18/{$lat}/{$lon}";
    }

    private function safeWebUrl(?string $value): ?string
    {
        if ($value === null || filter_var($value, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        return in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true) ? $value : null;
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
}
