@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#3d2b1f] dark:text-orange-100']) }}>
    {{ $value ?? $slot }}
</label>
