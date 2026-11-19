<?php

namespace App\Services;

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
        return match ($this->provider()) {
            'geoapify' => $this->geoapify->nearby($latitude, $longitude, $radius, $preference, $dish),
            'google' => $this->google->nearby($latitude, $longitude, $radius, $preference, $dish),
            default => ['places' => []],
        };
    }
}
