<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script>try { const theme = localStorage.getItem('nutrition-theme'); if (theme) document.documentElement.classList.toggle('dark', theme === 'dark'); } catch (e) {}</script>

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Source+Sans+Pro:wght@400;600;700;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-950 antialiased dark:text-zinc-100">
        <div class="auth-shell min-h-screen flex flex-col sm:justify-center items-center px-4 py-10">
            <div>
                <a href="/" class="text-2xl font-black text-[#3d2b1f] dark:text-orange-200">Dinh dưỡng Việt<span class="text-[#f26727]">.</span></a>
            </div>

            <div class="auth-card w-full sm:max-w-md mt-6 px-6 py-6 bg-white dark:bg-zinc-900 overflow-hidden rounded-2xl">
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
