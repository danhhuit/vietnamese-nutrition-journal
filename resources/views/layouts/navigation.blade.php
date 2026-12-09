@php($adminPortal = auth()->user()?->isAdmin() || auth()->user()?->permission_group_id !== null)
<nav x-data="{ open: false }" class="site-nav sticky top-0 z-40">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-3 py-4 sm:gap-4 sm:px-6 lg:px-8">
        @if($adminPortal)
            <button type="button" @click="$refs.adminDrawer.showModal()" class="admin-menu-button" aria-label="{{ __('Mở menu quản trị') }}" aria-controls="admin-drawer" aria-haspopup="dialog">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span class="hidden sm:inline">{{ __('Quản trị') }}</span>
            </button>
        @endif
        <a href="{{ $adminPortal ? route('admin.dashboard') : route('home') }}" class="min-w-0 truncate text-sm font-extrabold tracking-tight text-white hover:no-underline sm:text-lg">{{ __('Dinh dưỡng Việt') }}<span class="text-[#f26727]">.</span></a>
        <div class="hidden items-center gap-3 text-sm font-medium text-white lg:flex">
            @unless($adminPortal)
                <a href="{{ route('foods.index') }}">{{ __('Thực phẩm') }}</a>
                <a href="{{ route('dishes.index') }}">{{ __('Món Việt') }}</a>
                <a href="{{ route('restaurants.index') }}">{{ __('Quán ăn') }}</a>
                <a href="{{ route('calculator') }}">{{ __('Công cụ') }}</a>
                <x-location-button />
                @auth<a href="{{ route('journal.index') }}">{{ __('Nhật ký') }}</a><a href="{{ route('reports.index') }}">{{ __('Thống kê') }}</a><a href="{{ route('favorites.index') }}" class="nav-cta inline-flex min-h-10 items-center gap-1.5 whitespace-nowrap"><svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>{{ __('Yêu thích') }}</a>@endauth
            @endunless
            <button type="button" class="theme-toggle" onclick="window.toggleNutritionTheme()" aria-label="{{ __('Đổi giao diện sáng tối') }}">
                <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.5 14.4A8.5 8.5 0 0 1 9.6 3.5 8.5 8.5 0 1 0 20.5 14.4Z"/></svg>
            </button>
            <form method="POST" action="{{ route('locale.update') }}">@csrf<select name="locale" aria-label="{{ __('Ngôn ngữ') }}" onchange="this.form.submit()" class="locale-select"><option value="vi" @selected(app()->getLocale()==='vi')>VI</option><option value="en" @selected(app()->getLocale()==='en')>EN</option></select></form>
            @auth
                <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button>{{ __('Đăng xuất') }}</button></form>
            @else
                <a href="{{ route('login') }}">{{ __('Đăng nhập') }}</a><a class="nav-cta" href="{{ route('register') }}">{{ __('Đăng ký') }}</a>
            @endauth
        </div>
        @unless($adminPortal)
            <div class="ml-auto flex shrink-0 items-center gap-2 lg:hidden">
                @auth
                    <a href="{{ route('favorites.index') }}" class="nav-cta inline-flex min-h-10 items-center justify-center" aria-label="{{ __('Yêu thích') }}" title="{{ __('Yêu thích') }}"><svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg></a>
                @endauth
                <x-location-button :icon-only="true" />
            </div>
        @endunless
        @auth<x-notification-bell />@endauth
        <button type="button" @click="open = !open" class="nav-cta shrink-0 lg:hidden" aria-label="{{ __('Mở menu') }}" :aria-expanded="open.toString()">{{ $adminPortal ? '···' : __('Menu') }}</button>
    </div>
    <div x-show="open" x-cloak x-transition class="space-y-3 border-t border-white/20 px-4 py-4 text-sm text-white lg:hidden">
        <div class="flex items-center gap-4"><button type="button" class="theme-toggle" onclick="window.toggleNutritionTheme()" aria-label="{{ __('Đổi giao diện sáng tối') }}"><svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2"/></svg><svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.5 14.4A8.5 8.5 0 0 1 9.6 3.5 8.5 8.5 0 1 0 20.5 14.4Z"/></svg></button><form method="POST" action="{{ route('locale.update') }}">@csrf<select name="locale" aria-label="{{ __('Ngôn ngữ') }}" onchange="this.form.submit()" class="locale-select"><option value="vi" @selected(app()->getLocale()==='vi')>VI</option><option value="en" @selected(app()->getLocale()==='en')>EN</option></select></form></div>
        @unless($adminPortal)
            @foreach([route('home')=>__('Trang chủ'),route('foods.index')=>__('Thực phẩm'),route('dishes.index')=>__('Món Việt'),route('restaurants.index')=>__('Quán ăn'),route('calculator')=>__('Công cụ')] as $url=>$label)<a class="block" href="{{ $url }}">{{ $label }}</a>@endforeach
            @auth<a class="block" href="{{ route('journal.index') }}">{{ __('Nhật ký') }}</a><a class="block" href="{{ route('reports.index') }}">{{ __('Thống kê') }}</a>@endauth
        @endunless
        @auth<a class="block" href="{{ route('profile.edit') }}">{{ __('Cá nhân') }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button>{{ __('Đăng xuất') }}</button></form>@endauth
    </div>
</nav>
