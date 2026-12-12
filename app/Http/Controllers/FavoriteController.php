<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Food;
use App\Models\Restaurant;
use App\Services\NutritionSummary;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class FavoriteController extends Controller
{
    private const TYPES = ['dish' => Dish::class, 'food' => Food::class, 'restaurant' => Restaurant::class];

    public function index(Request $request): View
    {
        $type = $request->query('type', 'dish');
        if (! is_string($type) || ! isset(self::TYPES[$type])) {
            $type = 'dish';
        }
        $term = trim($request->string('q')->limit(100, '')->toString());
        $model = self::TYPES[$type];
        $query = $request->user()->favorites()
            ->whereHasMorph('favoritable', $model, function ($items) use ($term) {
                if ($term !== '') {
                    $items->where('normalized_name', 'like', '%'.Food::normalize($term).'%');
                }
            })
            ->with(['favoritable' => fn (MorphTo $relation) => $relation->morphWithCount([
                $model => ['favorites'],
            ])])->latest()->orderByDesc('id');

        $favorites = $query->paginate(10);
        if ($favorites->currentPage() > $favorites->lastPage()) {
            $favorites = $query->paginate(10, page: $favorites->lastPage());
        }
        $favorites->appends(['type' => $type, 'q' => $term]);
        $favorites->each(function ($favorite) {
            if ($favorite->favoritable) {
                $favorite->favoritable->setAttribute('is_favorited', true);
            }
        });

        return view('favorites.index', compact('favorites', 'type', 'term'));
    }

    public function toggle(Request $request, string $type, int $id, NutritionSummary $summary): RedirectResponse|JsonResponse
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        $model = self::TYPES[$type]::findOrFail($id);
        $request->validate(['favorite' => ['sometimes', 'boolean']]);
        $favorites = $request->user()->favorites();
        $attributes = ['favoritable_type' => $model->getMorphClass(), 'favoritable_id' => $model->id];
        $favorited = $request->has('favorite')
            ? $request->boolean('favorite')
            : ! $favorites->whereMorphedTo('favoritable', $model)->exists();
        if ($favorited) {
            $request->user()->favorites()->firstOrCreate($attributes);
        } else {
            $request->user()->favorites()->whereMorphedTo('favoritable', $model)->delete();
        }
        $message = $favorited ? __('Đã thêm vào yêu thích.') : __('Đã bỏ yêu thích.');

        if ($request->expectsJson()) {
            $date = today()->toDateString();
            $log = $request->user()->dailyLogs()->with('entries')->whereDate('logged_on', $date)->first();
            $totals = $summary->totals($log);
            $target = (float) ($request->user()->healthProfile?->daily_calorie_target ?: 2000);
            $macroEnergy = $totals['protein_g'] * 4 + $totals['fat_g'] * 9 + $totals['carb_g'] * 4;

            return response()->json([
                'is_favorited' => $favorited,
                'favorite_count' => $model->favorites()->count(),
                'totals' => $totals,
                'calorie_progress' => round($totals['calories'] / $target * 100, 1),
                'macro_percent' => [
                    'protein' => $macroEnergy > 0 ? round($totals['protein_g'] * 4 / $macroEnergy * 100, 1) : 0,
                    'fat' => $macroEnergy > 0 ? round($totals['fat_g'] * 9 / $macroEnergy * 100, 1) : 0,
                    'carb' => $macroEnergy > 0 ? round($totals['carb_g'] * 4 / $macroEnergy * 100, 1) : 0,
                ],
                'water_total' => (int) $request->user()->waterLogs()->whereDate('logged_on', $date)->sum('amount_ml'),
                'warnings' => $summary->warnings($totals, $target),
                'message' => $message,
            ]);
        }

        return back()->with(['status' => $message, 'nutrition_sync' => 'favorites']);
    }
}
