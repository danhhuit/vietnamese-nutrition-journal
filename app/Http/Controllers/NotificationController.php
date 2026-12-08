<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

    public function read(Request $request, string $notification): JsonResponse
    {
        $request->user()->notifications()->whereKey($notification)->firstOrFail()->markAsRead();

        return response()->json(['unread_count' => $request->user()->unreadNotifications()->count()]);
    }
}
