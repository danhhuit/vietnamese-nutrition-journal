<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ auth()->user()?->dark_mode ? 'dark' : '' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script>try { const theme = localStorage.getItem('nutrition-theme'); if (theme) document.documentElement.classList.toggle('dark', theme === 'dark'); } catch (e) {}</script>

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/brand/dinh-duong-viet.svg') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body data-sync-user="{{ auth()->id() }}" data-sync-event="{{ session('nutrition_sync') }}" data-reminders='@json(auth()->user()?->isAdmin() || auth()->user()?->permission_group_id !== null ? [] : (auth()->user()?->healthProfile?->reminders ?? []))' class="font-sans antialiased text-slate-900 dark:text-slate-100">
        <div x-data class="app-shell flex min-h-screen flex-col">
            @include('layouts.navigation')
            @if(auth()->user()?->isAdmin() || auth()->user()?->permission_group_id !== null)
                <x-admin.navigation />
            @endif

            <!-- Page Heading -->
            @isset($header)
                <header @if(request()->routeIs('suggestions')) data-sync-region="suggestions-heading" @endif class="page-heading border-b text-zinc-950 dark:text-white">
                    <div class="page-heading-inner mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main @if(request()->routeIs('favorites.index', 'notifications.history', 'suggestions', 'health-profile.edit')) data-sync-region="{{ request()->route()->getName() }}" @endif class="page-main mx-auto w-full max-w-7xl flex-1 px-4 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
            @include('layouts.footer')
        </div>
        <div class="fixed right-4 top-20 z-50 w-[min(24rem,calc(100vw-2rem))] space-y-3" aria-live="polite">
            @if(session('status'))<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition class="toast toast-success"><span>{{ session('status') }}</span><button type="button" @click="show=false" aria-label="{{ __('Đóng thông báo') }}">×</button></div>@endif
            @if($errors->any())<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 8000)" x-show="show" x-transition class="toast toast-error"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><button type="button" @click="show=false" aria-label="{{ __('Đóng thông báo') }}">×</button></div>@endif
        </div>
        <div id="global-loading" class="loading-overlay" hidden aria-live="assertive" aria-label="{{ __('Đang xử lý') }}">
            <div class="loading-panel"><span class="loading-spinner" aria-hidden="true"></span><span>{{ __('Đang xử lý...') }}</span></div>
        </div>
    </body>
</html>
