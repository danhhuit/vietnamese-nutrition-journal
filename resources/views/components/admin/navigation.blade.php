<dialog data-admin-navigation id="admin-drawer" x-ref="adminDrawer" class="admin-drawer"
    aria-labelledby="admin-drawer-title" @click.self="$refs.adminDrawer.close()">
    <div class="admin-drawer-panel">
        <header class="admin-drawer-header">
            <h2 id="admin-drawer-title" class="text-lg font-bold">{{ __('Chức năng quản trị') }}</h2>
            <form method="dialog" data-no-loading>
                <button type="submit" autofocus class="admin-menu-button px-3 text-xl" aria-label="{{ __('Đóng menu') }}">×</button>
            </form>
        </header>
        <nav class="flex flex-col gap-2 text-sm" aria-label="{{ __('Quản trị') }}">
            <a class="admin-nav-link" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>{{ __('Tổng quan') }}</a>
            @if(auth()->user()->canAccess('manage_users'))
                <a class="admin-nav-link" href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="{{ request()->routeIs('admin.users.index') ? 'page' : 'true' }}" @endif>{{ __('Người dùng') }}</a>
                <a class="admin-nav-link" href="{{ route('admin.permission-groups.index') }}" @if(request()->routeIs('admin.permission-groups.*')) aria-current="{{ request()->routeIs('admin.permission-groups.index') ? 'page' : 'true' }}" @endif>{{ __('Nhóm quyền') }}</a>
            @endif
            @if(auth()->user()->canAccess('manage_catalog'))
                <div class="mt-3 border-t border-orange-100 pt-3 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:border-orange-900">{{ __('Nội dung') }}</div>
                <a class="admin-nav-link" href="{{ route('admin.foods.index') }}" @if(request()->routeIs('admin.foods.*')) aria-current="{{ request()->routeIs('admin.foods.index') ? 'page' : 'true' }}" @endif>{{ __('Thực phẩm') }}</a>
                <a class="admin-nav-link" href="{{ route('admin.dishes.index') }}" @if(request()->routeIs('admin.dishes.*')) aria-current="{{ request()->routeIs('admin.dishes.index') ? 'page' : 'true' }}" @endif>{{ __('Món Việt') }}</a>
                <a class="admin-nav-link" href="{{ route('admin.restaurants.index') }}" @if(request()->routeIs('admin.restaurants.*')) aria-current="{{ request()->routeIs('admin.restaurants.index') ? 'page' : 'true' }}" @endif>{{ __('Quán ăn') }}</a>
                <a class="admin-nav-link" href="{{ route('admin.taxonomies.index') }}" @if(request()->routeIs('admin.taxonomies.*')) aria-current="{{ request()->routeIs('admin.taxonomies.index') ? 'page' : 'true' }}" @endif>{{ __('Danh mục') }}</a>
            @endif
            @if(auth()->user()->canAccess('manage_system'))
                <div class="mt-3 border-t border-orange-100 pt-3 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:border-orange-900">{{ __('Hệ thống') }}</div>
                <a class="admin-nav-link" href="{{ route('admin.settings.index') }}" @if(request()->routeIs('admin.settings.*')) aria-current="{{ request()->routeIs('admin.settings.index') ? 'page' : 'true' }}" @endif>{{ __('Công thức') }}</a>
                <a class="admin-nav-link" href="{{ route('admin.system.index') }}" @if(request()->routeIs('admin.system.*')) aria-current="{{ request()->routeIs('admin.system.index') ? 'page' : 'true' }}" @endif>{{ __('Bảo trì và sao lưu') }}</a>
            @endif
            @if(auth()->user()->canAccess('view_activity'))<a class="admin-nav-link mt-3 border-t border-orange-100 pt-3 dark:border-orange-900" href="{{ route('admin.activity.index') }}" @if(request()->routeIs('admin.activity.*')) aria-current="{{ request()->routeIs('admin.activity.index') ? 'page' : 'true' }}" @endif>{{ __('Xem nhật ký thao tác') }}</a>@endif
        </nav>
    </div>
</dialog>
