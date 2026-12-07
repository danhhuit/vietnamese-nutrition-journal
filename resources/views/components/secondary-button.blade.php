<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-xl border border-orange-200 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-orange-900 shadow-sm transition duration-150 ease-in-out hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 disabled:opacity-25 dark:border-orange-800 dark:bg-zinc-900 dark:text-orange-100 dark:hover:bg-orange-950']) }}>
    {{ $slot }}
</button>
