<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Food;
use App\Models\Restaurant;
use App\Services\NutritionSummary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class FavoriteController extends Controller
{
    private const TYPES = ['dish' => Dish::class, 'food' => Food::class, 'restaurant' => Restaurant::class];

    public function index(Request $request): View
    {
        return view('favorites.index', ['favorites' => $request->user()->favorites()->with('favoritable')->latest()->get()]);
    }

    public function toggle(Request $request, string $type, int $id, NutritionSummary $summary): RedirectResponse|JsonResponse
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        $model = self::TYPES[$type]::findOrFail($id);
        $favorite = $request->user()->favorites()->whereMorphedTo('favoritable', $model)->first();
        $favorite ? $favorite->delete() : $request->user()->favorites()->create(['favoritable_type' => $model->getMorphClass(), 'favoritable_id' => $model->id]);

        if ($request->expectsJson()) {
            $date = today()->toDateString();
            $log = $request->user()->dailyLogs()->with('entries')->whereDate('logged_on', $date)->first();
            $totals = $summary->totals($log);
            $target = (float) ($request->user()->healthProfile?->daily_calorie_target ?: 2000);
            $macroEnergy = $totals['protein_g'] * 4 + $totals['fat_g'] * 9 + $totals['carb_g'] * 4;

            return response()->json([
                'is_favorited' => $favorite === null,
                'totals' => $totals,
                'calorie_progress' => round($totals['calories'] / $target * 100, 1),
                'macro_percent' => [
                    'protein' => $macroEnergy > 0 ? round($totals['protein_g'] * 4 / $macroEnergy * 100, 1) : 0,
                    'fat' => $macroEnergy > 0 ? round($totals['fat_g'] * 9 / $macroEnergy * 100, 1) : 0,
                    'carb' => $macroEnergy > 0 ? round($totals['carb_g'] * 4 / $macroEnergy * 100, 1) : 0,
                ],
                'water_total' => (int) $request->user()->waterLogs()->whereDate('logged_on', $date)->sum('amount_ml'),
                'warnings' => $summary->warnings($totals, $target),
                'message' => $favorite ? __('Đã bỏ yêu thích.') : __('Đã thêm vào yêu thích.'),
            ]);
        }

        return back()->with(['status' => $favorite ? __('Đã bỏ yêu thích.') : __('Đã thêm vào yêu thích.'), 'nutrition_sync' => 'favorites']);
    }
}
