@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-orange-200 bg-white text-zinc-950 shadow-sm focus:border-[#f26727] focus:ring-[#f26727] dark:border-orange-900 dark:bg-zinc-950 dark:text-white']) }}>
