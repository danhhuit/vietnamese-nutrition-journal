<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

final class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:user,admin'],
            'status' => ['nullable', 'in:active,locked'],
            'profile' => ['nullable', 'in:yes,no'],
        ]);
        $term = trim($filters['q'] ?? '');
        $users = User::with('healthProfile')
            ->when($term !== '', fn ($query) => $query->where(fn ($matches) => $matches
                ->where('name', 'like', '%'.$term.'%')->orWhere('email', 'like', '%'.$term.'%')))
            ->when(filled($filters['role'] ?? null), fn ($query) => $query->where('role', $filters['role']))
            ->when(filled($filters['status'] ?? null), fn ($query) => $query->where('status', $filters['status']))
            ->when(($filters['profile'] ?? null) === 'yes', fn ($query) => $query->has('healthProfile'))
            ->when(($filters['profile'] ?? null) === 'no', fn ($query) => $query->doesntHave('healthProfile'))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.users', compact('users', 'filters'));
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 422, __('Không thể khóa tài khoản quản trị.'));
        $user->forceFill(['status' => $user->status === 'active' ? 'locked' : 'active'])->save();

        return back()->with('status', __('Đã cập nhật trạng thái người dùng.'));
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate(['password' => ['required', 'confirmed', Password::defaults()]]);
        $user->update(['password' => $data['password']]);

        return back()->with('status', __('Đã đổi mật khẩu người dùng.'));
    }
}
