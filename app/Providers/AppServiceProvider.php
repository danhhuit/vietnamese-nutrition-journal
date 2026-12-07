<?php

namespace App\Providers;

use App\Models\DailyLog;
use App\Models\Dish;
use App\Models\Food;
use App\Models\HealthProfile;
use App\Models\Restaurant;
use App\Models\SearchLog;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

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
        foreach ([User::class, HealthProfile::class, Food::class, Dish::class, Restaurant::class, DailyLog::class, SearchLog::class] as $model) {
            $model::saved(fn () => Cache::forget('admin.dashboard.stats'));
            $model::deleted(fn () => Cache::forget('admin.dashboard.stats'));
        }
    }
}
