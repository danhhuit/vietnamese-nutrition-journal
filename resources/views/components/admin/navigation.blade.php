<div x-show="adminMenuOpen" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-black/50" @click="adminMenuOpen = false" aria-hidden="true"></div>
<aside data-admin-navigation id="admin-drawer" x-show="adminMenuOpen" x-cloak x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100" x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="-translate-x-full opacity-0" class="fixed bottom-4 left-3 top-20 z-50 w-[min(19rem,calc(100vw-1.5rem))] overflow-y-auto rounded-2xl border border-emerald-200 bg-white p-5 shadow-2xl dark:border-emerald-900 dark:bg-zinc-900" aria-label="{{ __('Chức năng quản trị') }}" :aria-hidden="(!adminMenuOpen).toString()">
    <div class="mb-5 flex items-center justify-between border-b border-emerald-100 pb-4 dark:border-emerald-900"><h2 class="text-lg font-bold">{{ __('Chức năng quản trị') }}</h2><button type="button" @click="adminMenuOpen = false" class="rounded-lg px-3 py-1 text-2xl hover:bg-emerald-50 dark:hover:bg-zinc-800" aria-label="{{ __('Đóng menu') }}">×</button></div>
    <nav class="flex flex-col gap-2 text-sm" aria-label="{{ __('Quản trị') }}">
        <a class="admin-nav-link" href="{{ route('admin.dashboard') }}">{{ __('Tổng quan') }}</a>
        @if(auth()->user()->canAccess('manage_users'))
            <a class="admin-nav-link" href="{{ route('admin.users.index') }}">{{ __('Người dùng') }}</a>
            <a class="admin-nav-link" href="{{ route('admin.permission-groups.index') }}">{{ __('Nhóm quyền') }}</a>
        @endif
        @if(auth()->user()->canAccess('manage_catalog'))
            <div class="mt-3 border-t border-emerald-100 pt-3 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:border-emerald-900">{{ __('Nội dung') }}</div>
            <a class="admin-nav-link" href="{{ route('admin.foods.index') }}">{{ __('Thực phẩm') }}</a>
            <a class="admin-nav-link" href="{{ route('admin.dishes.index') }}">{{ __('Món Việt') }}</a>
            <a class="admin-nav-link" href="{{ route('admin.restaurants.index') }}">{{ __('Quán ăn') }}</a>
            <a class="admin-nav-link" href="{{ route('admin.taxonomies.index') }}">{{ __('Danh mục') }}</a>
        @endif
        @if(auth()->user()->canAccess('manage_system'))
            <div class="mt-3 border-t border-emerald-100 pt-3 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:border-emerald-900">{{ __('Hệ thống') }}</div>
            <a class="admin-nav-link" href="{{ route('admin.settings.index') }}">{{ __('Công thức') }}</a>
            <a class="admin-nav-link" href="{{ route('admin.system.index') }}">{{ __('Bảo trì và sao lưu') }}</a>
        @endif
        @if(auth()->user()->canAccess('view_activity'))<a class="admin-nav-link mt-3 border-t border-emerald-100 pt-3 dark:border-emerald-900" href="{{ route('admin.activity.index') }}">{{ __('Xem nhật ký thao tác') }}</a>@endif
    </nav>
</aside>
