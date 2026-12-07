<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsurePublicNutritionAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user()?->isAdmin() || $request->user()?->permission_group_id !== null, 403);

        return $next($request);
    }
}
