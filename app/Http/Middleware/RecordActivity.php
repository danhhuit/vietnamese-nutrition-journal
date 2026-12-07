<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\ActionNotice;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

final class RecordActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if ($request->routeIs('notifications.index', 'notifications.read')) {
            return $response;
        }

        if ($request->user() && Schema::hasTable('activity_logs')) {
            ActivityLog::create([
                'user_id' => $request->user()->id,
                'action' => $request->method(),
                'route_name' => $request->route()?->getName(),
                'path' => substr($request->path(), 0, 255),
                'ip_address' => $request->ip(),
                'status_code' => $response->getStatusCode(),
            ]);

            if ($response->getStatusCode() < 400 && $request->isMethod('GET') === false && Schema::hasTable('notifications')) {
                $route = $request->route()?->getName() ?? '';
                $title = match ($route) {
                    'journal.store' => 'Đã ghi món vào nhật ký',
                    'journal.water', 'journal.water.remove' => 'Đã cập nhật nhật ký nước',
                    'favorites.toggle' => 'Đã cập nhật món yêu thích',
                    'health-profile.update' => 'Đã cập nhật hồ sơ sức khỏe',
                    'admin.system.backup' => 'Đã tạo bản sao lưu',
                    'admin.system.restore' => 'Đã phục hồi bản sao lưu',
                    'admin.system.maintenance' => 'Đã thay đổi trạng thái bảo trì',
                    'register.store' => 'Chào mừng bạn đến với Dinh dưỡng Việt',
                    default => str_starts_with($route, 'admin.') ? 'Đã cập nhật dữ liệu quản trị' : 'Thao tác đã hoàn tất',
                };
                $url = str_starts_with($route, 'admin.') ? route('admin.dashboard', absolute: false) : ($route === 'register.store' ? route('dashboard', absolute: false) : (str_starts_with($route, 'journal.') ? route('journal.index', absolute: false) : route('profile.edit', absolute: false)));
                $request->user()->notify(new ActionNotice($title, $url));

                if ($route === 'register.store') {
                    User::where('role', 'admin')->where('id', '!=', $request->user()->id)->each(fn (User $admin) => $admin->notify(new ActionNotice('Có tài khoản mới đăng ký', route('admin.users.index', absolute: false))));
                }
            }
        }

        return $response;
    }
}
