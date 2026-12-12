<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyLog;
use App\Models\Dish;
use App\Models\Food;
use App\Models\FoodLogEntry;
use App\Models\HealthProfile;
use App\Models\Restaurant;
use App\Models\SearchLog;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $cached = Cache::get('admin.dashboard.stats');
        if (is_array($cached) && ! array_key_exists('demo_users', $cached)) {
            Cache::forget('admin.dashboard.stats');
        }
        $stats = Cache::remember('admin.dashboard.stats', now()->addMinutes(30), fn (): array => [
            'users' => User::count(),
            'health_profiles' => HealthProfile::whereHas('user', fn ($query) => $query->where('role', 'user'))->count(),
            'health_profiles_missing' => User::where('role', 'user')->doesntHave('healthProfile')->count(),
            'foods' => Food::count(),
            'dishes' => Dish::count(),
            'restaurants' => Restaurant::count(),
            'searches' => SearchLog::count(),
            'logs_today' => DailyLog::whereDate('logged_on', today())->count(),
            'logs_week' => DailyLog::whereBetween('logged_on', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'demo_users' => User::where('email', 'like', 'demo-%@example.test')->count(),
            'demo_entries' => FoodLogEntry::where('source', 'demo')->count(),
            'demo_searches' => SearchLog::where('query', 'like', '[DEMO]%')->count(),
        ]);

        return view('admin.dashboard', ['stats' => $stats, 'popular' => Dish::orderByDesc('viewed_count')->limit(10)->get()]);
    }
}
