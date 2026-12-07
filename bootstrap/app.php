<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureApplicationAvailable;
use App\Http\Middleware\EnsureNutritionUser;
use App\Http\Middleware\EnsurePublicNutritionAccess;
use App\Http\Middleware\RecordActivity;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn (Request $request): string => $request->is('admin', 'admin/*') ? route('login.admin') : route('login'));
        $middleware->web(append: [SetLocale::class, EnsureApplicationAvailable::class, SecurityHeaders::class, RecordActivity::class]);
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'active' => EnsureAccountIsActive::class,
            'nutrition.user' => EnsureNutritionUser::class,
            'nutrition.public' => EnsurePublicNutritionAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
