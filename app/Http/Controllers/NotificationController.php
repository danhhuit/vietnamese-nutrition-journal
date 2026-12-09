<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'unread_count' => $request->user()->unreadNotifications()->count(),
            'items' => $request->user()->notifications()->latest()->limit(12)->get()->map(fn ($notice): array => [
                'id' => $notice->id,
                'title' => __($notice->data['title'] ?? ''),
                'url' => $notice->data['url'] ?? '#',
                'read' => $notice->read_at !== null,
                'created_at' => $notice->created_at?->diffForHumans(),
            ])->all(),
        ]);
    }

    public function history(Request $request): View
    {
        return view('notifications.history', [
            'notifications' => $request->user()->notifications()->latest()->orderByDesc('id')->paginate(20),
        ]);
    }

    public function read(Request $request, string $notification): JsonResponse|RedirectResponse
    {
        $request->user()->notifications()->whereKey($notification)->firstOrFail()->markAsRead();

        if (! $request->expectsJson()) {
            return redirect()->route('notifications.history')->with('nutrition_sync', 'notifications');
        }

        return response()->json(['unread_count' => $request->user()->unreadNotifications()->count()]);
    }
}
