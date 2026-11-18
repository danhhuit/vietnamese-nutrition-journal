@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-emerald-950 dark:text-emerald-100']) }}>
    {{ $value ?? $slot }}
</label>
