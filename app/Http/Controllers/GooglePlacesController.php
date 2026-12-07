<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Services\NearbyPlacesService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

final class GooglePlacesController extends Controller
{
    public function __invoke(Request $request, NearbyPlacesService $places): View
    {
        $data = $request->validate([
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', 'integer', 'between:250,10000'],
            'preference' => ['nullable', 'in:vietnamese,vegetarian,healthy,seafood,all'],
            'dish' => ['nullable', 'string', 'max:100'],
        ]);
        $configured = $places->configured();
        $provider = $places->provider();
        $hasLocation = isset($data['latitude'], $data['longitude']);
        $radius = (int) ($data['radius'] ?? 2000);
        $preference = (string) ($data['preference'] ?? ($request->user()?->healthProfile?->goal === 'lose' ? 'healthy' : 'vietnamese'));
        $dish = trim((string) ($data['dish'] ?? ''));
        $results = ['places' => []];
        $error = null;

        if ($configured && $hasLocation) {
            try {
                $results = $places->nearby((float) $data['latitude'], (float) $data['longitude'], $radius, $preference, $dish ?: null);
            } catch (RuntimeException $exception) {
                report($exception);
                $error = $exception->getMessage().' '.__('Danh sách bên dưới là quán tham khảo trong ứng dụng; vui lòng kiểm tra địa chỉ trước khi đến.');
                $results['places'] = Restaurant::query()->orderBy('name')->limit(12)->get()->map(fn (Restaurant $restaurant): array => [
                    'id' => 'local-'.$restaurant->id,
                    'name' => $restaurant->name,
                    'address' => $restaurant->address,
                    'maps_url' => $restaurant->mapsUrl(),
                    'rating' => null,
                    'rating_count' => null,
                    'price_level' => null,
                    'open_now' => null,
                    'phone' => null,
                    'website' => null,
                    'type' => __('Quán tham khảo'),
                    'business_status' => null,
                    'distance_m' => null,
                ])->all();
                $provider = 'local';
            }
        }

        return view('catalog.google-places', [
            'configured' => $configured,
            'provider' => $provider,
            'hasLocation' => $hasLocation,
            'places' => $results['places'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'radius' => $radius,
            'preference' => $preference,
            'dish' => $dish,
            'error' => $error,
        ]);
    }
}
