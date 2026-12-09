<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DishController as AdminDishController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\PermissionGroupController;
use App\Http\Controllers\Admin\RestaurantController as AdminRestaurantController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SystemController as AdminSystemController;
use App\Http\Controllers\Admin\TaxonomyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CatalogDiscoveryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GooglePlacesController;
use App\Http\Controllers\HealthProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NutritionPdfController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\RecordActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->middleware('nutrition.public')->name('search');
Route::get('/search/suggestions', [CatalogDiscoveryController::class, 'suggest'])
    ->middleware(['nutrition.public', 'throttle:catalog-suggest'])->withoutMiddleware(RecordActivity::class)->name('search.suggest');
Route::get('/foods', [HomeController::class, 'foods'])->middleware('nutrition.public')->name('foods.index');
Route::get('/foods/{food}', [HomeController::class, 'food'])->middleware('nutrition.public')->name('foods.show');
Route::get('/dishes', [HomeController::class, 'dishes'])->middleware('nutrition.public')->name('dishes.index');
Route::get('/dishes/{dish}', [HomeController::class, 'dish'])->middleware('nutrition.public')->name('dishes.show');
Route::get('/dishes/{dish}/pdf', [NutritionPdfController::class, 'dish'])
    ->middleware(['nutrition.public', 'throttle:catalog-pdf'])->name('dishes.pdf');
Route::get('/restaurants', [HomeController::class, 'restaurants'])->middleware('nutrition.public')->name('restaurants.index');
Route::get('/restaurants/google', GooglePlacesController::class)->middleware(['nutrition.public', 'throttle:30,1'])->name('restaurants.google');
Route::get('/restaurants/{restaurant}', [HomeController::class, 'restaurant'])->middleware('nutrition.public')->name('restaurants.show');
Route::post('/{catalog}/{id}/share', [CatalogDiscoveryController::class, 'share'])->whereIn('catalog', ['dishes', 'restaurants'])->whereNumber('id')
    ->middleware(['nutrition.public', 'throttle:catalog-share'])->withoutMiddleware(RecordActivity::class)->name('catalog.share');
Route::get('/compare', [HomeController::class, 'compare'])->middleware('nutrition.public')->name('compare');
Route::match(['get', 'post'], '/calculator', [HomeController::class, 'calculator'])->middleware('nutrition.public')->name('calculator');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::post('/locale', function (Request $request): RedirectResponse {
    $data = $request->validate(['locale' => ['required', 'in:vi,en']]);
    $request->session()->put('locale', $data['locale']);
    $request->user()?->update(['locale' => $data['locale']]);

    return back();
})->name('locale.update');

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/notifications', [NotificationController::class, 'index'])->middleware('throttle:notification-poll')->name('notifications.index');
    Route::get('/notifications/history', [NotificationController::class, 'history'])->name('notifications.history');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'read'])->middleware('throttle:notification-read')->name('notifications.read');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'active', 'nutrition.user'])->group(function (): void {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/suggestions', [HomeController::class, 'suggestions'])->name('suggestions');
    Route::get('/health-profile', [HealthProfileController::class, 'edit'])->name('health-profile.edit');
    Route::get('/health-profile/pdf', [NutritionPdfController::class, 'profile'])->middleware('throttle:catalog-pdf')->name('health-profile.pdf');
    Route::put('/health-profile', [HealthProfileController::class, 'update'])->name('health-profile.update');
    Route::delete('/health-profile', [HealthProfileController::class, 'destroy'])->name('health-profile.destroy');
    Route::patch('/preferences', [HealthProfileController::class, 'preferences'])->name('preferences.update');
    Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
    Route::post('/journal/entries', [JournalController::class, 'store'])->name('journal.store');
    Route::patch('/journal/entries/{entry}', [JournalController::class, 'update'])->name('journal.update');
    Route::delete('/journal/entries/{entry}', [JournalController::class, 'destroy'])->name('journal.destroy');
    Route::post('/journal/water', [JournalController::class, 'water'])->name('journal.water');
    Route::delete('/journal/water', [JournalController::class, 'removeWater'])->name('journal.water.remove');
    Route::post('/journal/weight', [JournalController::class, 'weight'])->name('journal.weight');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{type}/{id}', [FavoriteController::class, 'toggle'])->whereIn('type', ['dish', 'food', 'restaurant'])->name('favorites.toggle');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'active', 'admin'])->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('foods', AdminFoodController::class)->except('show');
    Route::resource('dishes', AdminDishController::class)->except('show');
    Route::resource('restaurants', AdminRestaurantController::class)->except('show');
    Route::get('/taxonomies', [TaxonomyController::class, 'index'])->name('taxonomies.index');
    Route::post('/taxonomies/{type}/{id?}', [TaxonomyController::class, 'save'])->whereIn('type', ['group', 'unit', 'allergy'])->name('taxonomies.save');
    Route::delete('/taxonomies/{type}/{id}', [TaxonomyController::class, 'destroy'])->whereIn('type', ['group', 'unit', 'allergy'])->name('taxonomies.destroy');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::patch('/users/{user}/group', [AdminUserController::class, 'updateGroup'])->name('users.group');
    Route::patch('/users/{user}/password', [AdminUserController::class, 'updatePassword'])->name('users.password');
    Route::get('/permission-groups', [PermissionGroupController::class, 'index'])->name('permission-groups.index');
    Route::post('/permission-groups', [PermissionGroupController::class, 'store'])->name('permission-groups.store');
    Route::delete('/permission-groups/{group}', [PermissionGroupController::class, 'destroy'])->name('permission-groups.destroy');
    Route::get('/activity', ActivityController::class)->name('activity.index');
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::get('/system', [AdminSystemController::class, 'index'])->name('system.index');
    Route::put('/system/maintenance', [AdminSystemController::class, 'maintenance'])->name('system.maintenance');
    Route::post('/system/backup', [AdminSystemController::class, 'backup'])->name('system.backup');
    Route::get('/system/backups/{file}', [AdminSystemController::class, 'download'])->name('system.backups.download');
    Route::post('/system/restore', [AdminSystemController::class, 'restore'])->name('system.restore');
});

require __DIR__.'/auth.php';
