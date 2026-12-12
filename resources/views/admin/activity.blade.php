<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-bold">Nhật ký thao tác</h1></x-slot>

    <form method="GET" action="{{ route('admin.activity.index') }}" class="card mb-5">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            <div><label class="label" for="activity-user">ID người dùng</label><input id="activity-user" name="user_id" type="number" min="1" class="input" value="{{ $filters['user_id'] ?? '' }}"></div>
            <div><label class="label" for="activity-actor">Tên hoặc email</label><input id="activity-actor" name="actor" class="input" maxlength="100" value="{{ $filters['actor'] ?? '' }}" placeholder="Người thực hiện"></div>
            <div><label class="label" for="activity-action">Thao tác</label><input id="activity-action" name="action" class="input" maxlength="20" value="{{ $filters['action'] ?? '' }}" placeholder="Ví dụ: login, demo"></div>
            <div><label class="label" for="activity-status">Mã HTTP</label><input id="activity-status" name="status_code" type="number" min="100" max="599" class="input" value="{{ $filters['status_code'] ?? '' }}" placeholder="Ví dụ: 200"></div>
            <div><label class="label" for="activity-from">Từ ngày</label><input id="activity-from" name="from" type="date" class="input" value="{{ $filters['from'] ?? '' }}"></div>
            <div><label class="label" for="activity-to">Đến ngày</label><input id="activity-to" name="to" type="date" class="input" value="{{ $filters['to'] ?? '' }}"></div>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-3"><button class="btn">Lọc</button><a class="btn-secondary" href="{{ route('admin.activity.index') }}">Xóa lọc</a><span class="text-sm text-zinc-600 dark:text-zinc-300">{{ number_format($logs->total()) }} kết quả</span></div>
    </form>

    <div class="table-wrap" tabindex="0" role="region" aria-label="{{ __('Nhật ký thao tác') }}">
        <table class="table">
            <thead><tr><th>Thời gian</th><th>Người dùng</th><th>Thao tác</th><th>Đường dẫn</th><th>Kết quả</th><th>IP</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? 'Khách / tài khoản đã xóa' }} @if($log->user_id)<span class="block text-xs text-zinc-500">#{{ $log->user_id }}</span>@endif</td>
                        <td>{{ $log->action }} @if($log->action === 'demo')<span class="text-xs text-amber-700 dark:text-amber-300">(mô phỏng)</span>@endif</td>
                        <td>{{ $log->path }}</td>
                        <td>{{ $log->status_code }}</td>
                        <td>{{ $log->ip_address ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Không có thao tác phù hợp.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $logs->links() }}</div>
</x-app-layout>
