<x-guest-layout>
    <h1 class="auth-heading">{{ __('Đăng ký') }}</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password" minlength="12" maxlength="128"
                            required autocomplete="new-password" />

            <p class="mt-1 text-xs text-zinc-600 dark:text-zinc-300">{{ __('Mật khẩu từ 12 đến 128 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.') }}</p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" minlength="12" maxlength="128" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="auth-actions">
            <a class="rounded-md text-sm text-orange-800 underline focus:outline-none focus:ring-2 focus:ring-orange-500 dark:text-orange-200" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="grow sm:grow-0">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
