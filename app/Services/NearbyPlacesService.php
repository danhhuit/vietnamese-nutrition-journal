<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use RuntimeException;

final class NearbyPlacesService
{
    public function __construct(
        private readonly GeoapifyPlacesService $geoapify,
        private readonly GooglePlacesService $google,
    ) {}

    public function configured(): bool
    {
        return $this->provider() !== null;
    }

    public function provider(): ?string
    {
        if (filled(config('services.geoapify.key'))) {
            return 'geoapify';
        }

        if (filled(config('services.google_places.key'))) {
            return 'google';
        }

        return null;
    }

    /** @return array{places: list<array<string, mixed>>} */
    public function nearby(float $latitude, float $longitude, int $radius, string $preference, ?string $dish = null): array
    {
        $key = 'nearby:'.hash('sha256', implode('|', [round($latitude, 3), round($longitude, 3), $radius, $preference, mb_strtolower(trim($dish ?? '')), app()->getLocale(), $this->provider()]));

        return Cache::remember($key, now()->addMinutes(20), function () use ($latitude, $longitude, $radius, $preference, $dish): array {
            if ($this->provider() === 'geoapify') {
                try {
                    return $this->geoapify->nearby($latitude, $longitude, $radius, $preference, $dish);
                } catch (RuntimeException $exception) {
                    report($exception);
                    if (filled(config('services.google_places.key'))) {
                        return $this->google->nearby($latitude, $longitude, $radius, $preference, $dish);
                    }

                    throw $exception;
                }
            }

            return $this->provider() === 'google'
                ? $this->google->nearby($latitude, $longitude, $radius, $preference, $dish)
                : ['places' => []];
        });
    }
}
