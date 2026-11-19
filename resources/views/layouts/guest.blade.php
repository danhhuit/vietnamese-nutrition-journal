<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script>try { const theme = localStorage.getItem('nutrition-theme'); if (theme) document.documentElement.classList.toggle('dark', theme === 'dark'); } catch (e) {}</script>

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-950 antialiased dark:text-zinc-100">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-10 bg-emerald-50 dark:bg-zinc-950">
            <div>
                <a href="/" class="text-lg font-bold text-[#2A8627] dark:text-emerald-300">Dinh dưỡng Việt</a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white dark:bg-zinc-900 border border-emerald-100 dark:border-emerald-950 overflow-hidden rounded-2xl shadow-xl shadow-emerald-950/5">
                {{ $slot }}
            </div>
        </div>
        <div class="fixed right-4 top-4 z-50 w-[min(24rem,calc(100vw-2rem))] space-y-3" aria-live="polite">
            @if(session('status'))<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition class="toast toast-success"><span>{{ session('status') }}</span><button type="button" @click="show=false" aria-label="Đóng thông báo">×</button></div>@endif
            @if($errors->any())<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 8000)" x-show="show" x-transition class="toast toast-error"><div><strong>Không thể hoàn tất</strong><ul class="mt-1 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" @click="show=false" aria-label="Đóng thông báo">×</button></div>@endif
        </div>
        <div id="global-loading" class="loading-overlay" hidden aria-live="assertive" aria-label="Đang xử lý"><div class="loading-panel"><span class="loading-spinner" aria-hidden="true"></span><span>Đang xử lý...</span></div></div>
    </body>
</html>
