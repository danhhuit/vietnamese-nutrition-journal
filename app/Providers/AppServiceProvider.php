<?php

namespace App\Providers;

use App\Models\DailyLog;
use App\Models\Dish;
use App\Models\Food;
use App\Models\HealthProfile;
use App\Models\Restaurant;
use App\Models\SearchLog;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(fn () => Password::min(12)->max(128)->mixedCase()->numbers()->symbols());
        RateLimiter::for('notification-poll', fn (Request $request) => Limit::perMinute(60)->by($request->user()->id));
        RateLimiter::for('notification-read', fn (Request $request) => Limit::perMinute(30)->by($request->user()->id));
        RateLimiter::for('catalog-suggest', fn (Request $request) => Limit::perMinute(90)->by($request->user()->id ?? $request->ip()));
        RateLimiter::for('catalog-share', fn (Request $request) => Limit::perMinute(30)->by($request->user()->id ?? $request->ip()));
        RateLimiter::for('catalog-pdf', fn (Request $request) => Limit::perMinute(20)->by($request->user()->id ?? $request->ip()));

        foreach ([User::class, HealthProfile::class, Food::class, Dish::class, Restaurant::class, DailyLog::class, SearchLog::class] as $model) {
            $model::saved(fn () => Cache::forget('admin.dashboard.stats'));
            $model::deleted(fn () => Cache::forget('admin.dashboard.stats'));
        }
    }
}
