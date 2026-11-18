@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border-emerald-200 bg-white text-zinc-950 shadow-sm focus:border-[#2A8627] focus:ring-[#2A8627] dark:border-emerald-900 dark:bg-zinc-950 dark:text-white']) }}>
