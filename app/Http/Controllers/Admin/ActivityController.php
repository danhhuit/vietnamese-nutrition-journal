<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ActivityController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'user_id' => ['nullable', 'integer', 'min:1'],
            'actor' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:20'],
            'status_code' => ['nullable', 'integer', 'between:100,599'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $logs = ActivityLog::query()->with('user:id,name,email')
            ->when(isset($filters['user_id']), fn ($query) => $query->where('user_id', $filters['user_id']))
            ->when(filled($filters['actor'] ?? null), fn ($query) => $query->whereHas('user', fn ($user) => $user
                ->where(fn ($match) => $match
                    ->where('name', 'like', '%'.trim($filters['actor']).'%')
                    ->orWhere('email', 'like', '%'.trim($filters['actor']).'%'))))
            ->when(filled($filters['action'] ?? null), fn ($query) => $query->where('action', $filters['action']))
            ->when(isset($filters['status_code']), fn ($query) => $query->where('status_code', $filters['status_code']))
            ->when(filled($filters['from'] ?? null), fn ($query) => $query->whereDate('created_at', '>=', $filters['from']))
            ->when(filled($filters['to'] ?? null), fn ($query) => $query->whereDate('created_at', '<=', $filters['to']))
            ->latest()->paginate(30)->withQueryString();

        return view('admin.activity', compact('logs', 'filters'));
    }
}
