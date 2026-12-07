<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-zinc-900 dark:text-zinc-100">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="card p-4 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card p-4 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            @unless(auth()->user()->isAdmin() || auth()->user()->permission_group_id !== null)
            <div class="card p-4 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            @endunless
        </div>
    </div>
    @unless(auth()->user()->isAdmin() || auth()->user()->permission_group_id !== null)
        <div class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8">
            <div class="card p-4 sm:p-8">
                <h2 class="text-lg font-medium">Dinh dưỡng & tiện ích</h2>
                <div class="mt-4">
                    <a class="btn" href="{{ route('health-profile.edit') }}">Hồ sơ thể trạng</a>
                </div>
            </div>
        </div>
    @endunless
</x-app-layout>
