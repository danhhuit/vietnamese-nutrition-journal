@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-emerald-500 px-1 pt-1 text-sm font-medium leading-5 text-zinc-950 transition duration-150 ease-in-out focus:border-emerald-700 focus:outline-none dark:text-zinc-100'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-zinc-600 transition duration-150 ease-in-out hover:border-emerald-300 hover:text-zinc-900 focus:border-emerald-300 focus:text-zinc-900 focus:outline-none dark:text-zinc-300 dark:hover:text-white dark:focus:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
