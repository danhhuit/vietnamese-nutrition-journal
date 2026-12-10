@props(['item', 'detail' => false])

@php
    $type = $item instanceof \App\Models\Dish ? 'dish' : 'restaurant';
    $group = $type === 'dish' ? 'dishes' : 'restaurants';
    $featured = collect(config("home_media.{$group}"))->firstWhere($type, $item->name)['image'] ?? null;
    $photo = $item->image_url ?: (config("catalog_media.{$group}")[$item->name] ?? $featured);
    if ($photo && !$item->image_url && !is_file(public_path(ltrim($photo, '/')))) {
        $photo = null;
    }
    $fallback = asset(config("catalog_media.fallback.{$type}"));
@endphp

<figure @class(['relative overflow-hidden', 'mb-6 rounded-2xl' => $detail])>
    <img src="{{ $photo ? asset($photo) : $fallback }}" alt="{{ $detail && $photo ? $item->name : '' }}"
        @class(['w-full object-cover', 'h-56 sm:h-72' => $detail, 'catalog-card-image' => !$detail])
        width="480" height="280" loading="lazy"
        @if($photo) data-catalog-fallback="{{ $fallback }}" @endif>
    <figcaption @class(['absolute bottom-2 right-2 rounded-md bg-black/75 px-2 py-1 text-xs text-white', 'hidden' => $photo])>
        {{ __('Ảnh minh họa') }}
    </figcaption>
</figure>
