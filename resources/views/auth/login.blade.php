<x-guest-layout>
    <div class="mb-5 rounded-xl {{ $adminPortal ? 'bg-zinc-900 text-white dark:bg-emerald-900' : 'bg-emerald-50 text-emerald-950 dark:bg-emerald-950 dark:text-white' }} p-4">
        <h1 class="text-xl font-bold">{{ $adminPortal ? __('Đăng nhập quản trị') : __('Đăng nhập người dùng') }}</h1>
        <p class="mt-1 text-sm">{{ $adminPortal ? __('Quản lý hệ thống, nội dung và tài khoản.') : __('Theo dõi dinh dưỡng và nhật ký của bạn.') }}</p>
    </div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route($adminPortal ? 'login.admin.store' : 'login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-emerald-300 text-[#2A8627] shadow-sm focus:ring-emerald-600" name="remember">
                <span class="ms-2 text-sm text-zinc-600 dark:text-zinc-300">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="rounded-md text-sm text-emerald-800 underline focus:outline-none focus:ring-2 focus:ring-emerald-600 dark:text-emerald-200" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    @unless($adminPortal)<p class="mt-5 text-center text-sm"><a class="text-emerald-800 underline dark:text-emerald-200" href="{{ route('register') }}">{{ __('Tạo tài khoản mới') }}</a></p>@endunless
</x-guest-layout>
