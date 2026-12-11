<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-black">{{ __('Cài đặt') }}</h1>
    </x-slot>

    <div class="mx-auto grid w-full max-w-2xl gap-5">
        <div class="card p-5 sm:p-7">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-5 sm:p-7">
            @include('profile.partials.update-password-form')
        </div>

        @unless(auth()->user()->isAdmin() || auth()->user()->permission_group_id !== null)
            <div class="card p-5 sm:p-7">
                @include('profile.partials.delete-user-form')
            </div>
        @endunless
    </div>
</x-app-layout>
