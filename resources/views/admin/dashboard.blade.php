<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-bold">Quản trị hệ thống</h1></x-slot>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach(['users' => 'Người dùng', 'health_profiles' => 'Hồ sơ sức khỏe', 'health_profiles_missing' => 'Chưa có hồ sơ sức khỏe', 'foods' => 'Thực phẩm', 'dishes' => 'Món Việt', 'restaurants' => 'Quán ăn', 'searches' => 'Lượt tra cứu', 'logs_today' => 'Nhật ký hôm nay', 'logs_week' => 'Nhật ký tuần này'] as $key => $label)
            <div class="card"><small>{{ __($label) }}</small><div class="text-3xl font-bold">{{ $stats[$key] }}</div></div>
        @endforeach
    </div>
    <div class="card mt-6"><h2 class="text-xl font-bold">Quản lý tài khoản và cấu hình</h2><p class="mt-2 text-zinc-600 dark:text-zinc-300">Mở bảng chức năng phía trên để quản lý người dùng, dữ liệu, sao lưu và nhật ký thao tác.</p></div>
</x-app-layout>
