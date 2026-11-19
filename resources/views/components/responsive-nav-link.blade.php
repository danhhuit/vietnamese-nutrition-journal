@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-emerald-500 bg-emerald-50 py-2 pe-4 ps-3 text-start text-base font-medium text-emerald-800 transition duration-150 ease-in-out focus:border-emerald-700 focus:bg-emerald-100 focus:text-emerald-900 focus:outline-none dark:bg-emerald-950 dark:text-emerald-100'
            : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-medium text-zinc-600 transition duration-150 ease-in-out hover:border-emerald-300 hover:bg-emerald-50 hover:text-zinc-900 focus:border-emerald-300 focus:bg-emerald-50 focus:text-zinc-900 focus:outline-none dark:text-zinc-300 dark:hover:bg-emerald-950 dark:hover:text-white dark:focus:bg-emerald-950 dark:focus:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
