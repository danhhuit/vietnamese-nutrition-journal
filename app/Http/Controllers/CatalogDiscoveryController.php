<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Dish;
use App\Models\Restaurant;
use App\Services\CatalogDiscovery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

final class CatalogDiscoveryController extends Controller
{
    public function suggest(Request $request, CatalogDiscovery $catalog): JsonResponse
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'type' => ['nullable', Rule::in(array_keys(CatalogDiscovery::MODELS))]]);
        $term = trim($data['q'] ?? '');
        if (mb_strlen($term) < 2) {
            return response()->json(['items' => []]);
        }

        $items = collect();
        foreach (CatalogDiscovery::MODELS as $type => $model) {
            if (isset($data['type']) && $data['type'] !== $type) {
                continue;
            }
            $matches = $catalog->matchName($model::query()->select($model === Restaurant::class ? ['id', 'name', 'area'] : ['id', 'name', 'calories']), $term)
                ->withCount('favorites')->orderBy('name_rank')->orderByDesc('favorites_count')->orderBy('name')->orderBy('id')->limit(8)->get();
            foreach ($matches as $match) {
                $name = (string) $match->getAttribute('name');
                $items->push([
                    'name' => $name,
                    'type' => $type,
                    'label' => __(match ($type) {
                        'dish' => 'Món ăn', 'food' => 'Thực phẩm', default => 'Quán ăn'
                    }),
                    'url' => route(match ($type) {
                        'dish' => 'dishes.show', 'food' => 'foods.show', default => 'restaurants.show'
                    }, $match, absolute: false),
                    'description' => $type === 'restaurant' ? $match->getAttribute('area') : round((float) $match->getAttribute('calories')).' kcal'.($type === 'food' ? ' / 100 g' : ''),
                    'rank' => $match->getAttribute('name_rank'),
                    'favorites' => $match->getAttribute('favorites_count'),
                    'length' => mb_strlen($name),
                ]);
            }
        }

        return response()->json(['items' => $items->sortBy([['rank', 'asc'], ['favorites', 'desc'], ['length', 'asc'], ['name', 'asc']])
            ->take(8)->map(fn ($item) => array_diff_key($item, ['rank' => true, 'favorites' => true, 'length' => true]))->values()]);
    }

    public function share(Request $request, string $catalog, int $id): Response
    {
        $dish = $catalog === 'dishes';
        $data = $request->validate(['channel' => ['required', Rule::in($dish ? ['native_pdf'] : ['copy_text', 'native_text'])]]);
        ($dish ? Dish::class : Restaurant::class)::findOrFail($id);

        $channel = $data['channel'];
        $path = $catalog.'/'.$id;
        $visitor = $request->user() ? 'user:'.$request->user()->id : 'session:'.$request->session()->getId();
        $key = 'catalog-share:'.hash('sha256', $visitor.'|'.$path.'|'.$channel);
        if (Cache::add($key, true, now()->addMinutes(5))) {
            ActivityLog::create(['action' => $channel, 'route_name' => CatalogDiscovery::SHARE_EVENT, 'path' => $path, 'status_code' => 204]);
        }

        return response()->noContent();
    }
}
