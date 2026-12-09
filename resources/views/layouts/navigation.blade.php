@php
    $adminPortal = auth()->user()?->isAdmin() || auth()->user()?->permission_group_id !== null;
    $links = [
        route('foods.index') => __('Thực phẩm'),
        route('dishes.index') => __('Món Việt'),
        route('restaurants.index') => __('Quán ăn'),
        route('calculator') => __('Công cụ'),
    ];
    if (auth()->check() && !$adminPortal) {
        $links[route('journal.index')] = __('Nhật ký');
        $links[route('reports.index')] = __('Thống kê');
    }
@endphp

<nav x-data="{ open: false }" class="site-nav sticky top-0 z-40">
    <div class="mx-auto flex max-w-7xl items-center gap-2 px-2 py-3 sm:gap-4 sm:px-6 lg:px-8 @unless($adminPortal) xl:grid xl:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] @endunless">
        @if($adminPortal)
            <button type="button" @click="$refs.adminDrawer.showModal()" class="admin-menu-button" aria-label="{{ __('Mở menu quản trị') }}" aria-controls="admin-drawer" aria-haspopup="dialog">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span class="hidden sm:inline">{{ __('Quản trị') }}</span>
            </button>
        @else
            <button type="button" @click="open = !open" class="nav-icon lg:hidden" aria-label="{{ __('Mở menu') }}" aria-controls="site-mobile-links" :aria-expanded="open.toString()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        @endif

        <a href="{{ $adminPortal ? route('admin.dashboard') : route('home') }}" class="min-w-0 truncate text-sm font-extrabold tracking-tight text-white hover:no-underline sm:text-lg">{{ __('Dinh dưỡng Việt') }}<span class="text-[#f26727]">.</span></a>

        @unless($adminPortal)
            <div class="hidden items-center gap-4 whitespace-nowrap text-sm font-medium text-white lg:flex lg:flex-1 lg:justify-center">
                @foreach($links as $url => $label)
                    <a href="{{ $url }}">{{ $label }}</a>
                @endforeach
            </div>
        @endunless

        <div class="nav-tools ml-auto" data-nav-tools>
            @unless($adminPortal)
                @auth
                    <a href="{{ route('favorites.index') }}" class="nav-icon" aria-label="{{ __('Yêu thích') }}" title="{{ __('Yêu thích') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                    </a>
                @endauth
                <x-location-button />
            @endunless

            <button type="button" class="nav-icon theme-toggle" onclick="window.toggleNutritionTheme()" aria-label="{{ __('Đổi giao diện sáng tối') }}" title="{{ __('Đổi giao diện sáng tối') }}">
                <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.5 14.4A8.5 8.5 0 0 1 9.6 3.5 8.5 8.5 0 1 0 20.5 14.4Z"/></svg>
            </button>

            <form method="POST" action="{{ route('locale.update') }}">
                @csrf
                <select name="locale" aria-label="{{ __('Ngôn ngữ') }}" title="{{ __('Ngôn ngữ') }}" onchange="this.form.submit()" class="locale-select">
                    <option value="vi" @selected(app()->getLocale()==='vi')>VI</option>
                    <option value="en" @selected(app()->getLocale()==='en')>EN</option>
                </select>
            </form>

            @auth
                <x-notification-bell />
            @endauth

            <div x-data="{ accountOpen: false }" class="relative" @click.outside="accountOpen = false" @keydown.escape.stop="if (accountOpen) { accountOpen = false; $refs.accountButton.focus() }">
                <button type="button" x-ref="accountButton" class="nav-icon" @click="accountOpen = !accountOpen"
                    :aria-expanded="accountOpen.toString()" aria-controls="navigation-account"
                    aria-label="{{ auth()->check() ? __('Cá nhân') : __('Đăng nhập') }}"
                    title="{{ auth()->check() ? __('Cá nhân') : __('Đăng nhập') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg>
                </button>
                <div id="navigation-account" x-show="accountOpen" x-cloak class="nav-account-panel absolute right-0 top-full mt-2 grid w-44 gap-1 rounded-xl border border-orange-100 bg-white p-2 text-sm shadow-lg dark:border-zinc-700 dark:bg-zinc-900">
                    @auth
                        <a class="rounded-lg px-3 py-2 hover:bg-orange-50 dark:hover:bg-zinc-800" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full rounded-lg px-3 py-2 text-left hover:bg-orange-50 dark:hover:bg-zinc-800" type="submit">{{ __('Đăng xuất') }}</button>
                        </form>
                    @else
                        <a class="rounded-lg px-3 py-2 hover:bg-orange-50 dark:hover:bg-zinc-800" href="{{ route('login') }}">{{ __('Đăng nhập') }}</a>
                        <a class="rounded-lg px-3 py-2 hover:bg-orange-50 dark:hover:bg-zinc-800" href="{{ route('register') }}">{{ __('Đăng ký') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @unless($adminPortal)
        <div id="site-mobile-links" x-show="open" x-cloak x-transition class="space-y-3 border-t border-white/20 px-4 py-4 text-sm text-white lg:hidden">
            <a href="{{ route('home') }}" class="block">{{ __('Trang chủ') }}</a>
            @foreach($links as $url => $label)
                <a class="block" href="{{ $url }}">{{ $label }}</a>
            @endforeach
        </div>
    @endunless
</nav>
