<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class NutritionPdfController extends Controller
{
    public function dish(Request $request, Dish $dish): Response
    {
        $data = $request->validate(['grams' => ['nullable', 'numeric', 'between:1,3000']]);
        $grams = (float) ($data['grams'] ?? $dish->serving_grams);
        $dish->load(['allergies', 'ingredients']);

        return Pdf::loadView('pdf.dish', ['dish' => $dish, 'grams' => $grams, 'nutrition' => $dish->scaled($grams)])
            ->setPaper('a4')->download('dinh-duong-mon-'.$dish->id.'.pdf');
    }

    public function profile(Request $request): Response
    {
        $profile = $request->user()->healthProfile()->with('allergies')->firstOrFail();
        $response = Pdf::loadView('pdf.health-profile', ['profile' => $profile, 'exportedAt' => now()])
            ->setPaper('a4')->download('ho-so-suc-khoe.pdf');
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Robots-Tag', 'noindex, noarchive');

        return $response;
    }
}
