<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login', ['adminPortal' => false]);
    }

    public function createAdmin(): View
    {
        return view('auth.login', ['adminPortal' => true]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $adminAccount = $request->user()->isAdmin() || $request->user()->permission_group_id !== null;
        if ($adminAccount !== $request->routeIs('login.admin.store')) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => __('Vui lòng dùng trang đăng nhập phù hợp với vai trò tài khoản.')]);
        }

        $request->session()->regenerate();

        $intended = $request->session()->pull('url.intended');
        $local = is_string($intended) && str_starts_with($intended, url('/'));
        $adminPath = $local && ($intended === url('/admin') || str_starts_with($intended, url('/admin/')));
        if ($local && $adminAccount === $adminPath) {
            return redirect()->to($intended);
        }

        return redirect()->route($adminAccount ? 'admin.dashboard' : 'dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
