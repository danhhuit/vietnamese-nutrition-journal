@props(['disabled' => false])

@if($attributes->get('type') === 'password')
    <div class="relative" x-data="{ visible: false }">
        <input @disabled($disabled) {{ $attributes->except('type')->merge(['class' => 'input pr-12']) }} type="password" :type="visible ? 'text' : 'password'">
        <button type="button" data-password-toggle class="absolute right-2 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-orange-600 dark:text-zinc-300 dark:hover:bg-zinc-700 dark:hover:text-white" @click="visible = !visible" :aria-label="visible ? '{{ __('Ẩn mật khẩu') }}' : '{{ __('Hiện mật khẩu') }}'" :aria-pressed="visible.toString()">
            <svg x-show="!visible" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6-9.75-6-9.75-6Z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg x-show="visible" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 6.1A10.4 10.4 0 0 1 12 6c6.25 0 9.75 6 9.75 6a13.5 13.5 0 0 1-3.1 3.5M6.1 6.9C3.6 8.6 2.25 12 2.25 12s3.5 6 9.75 6c1.5 0 2.9-.35 4.1-.9M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
        </button>
    </div>
@else
    <input @disabled($disabled) {{ $attributes->merge(['class' => 'input']) }}>
@endif
