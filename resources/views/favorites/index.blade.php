<x-app-layout>
    <x-slot name="header"><h1>{{ __('Danh sách yêu thích') }}</h1></x-slot>

    @php
        $categories = [
            'dish' => [__('Món ăn'), 'dishes.show', 'bg-orange-100 text-orange-900 dark:bg-orange-950 dark:text-orange-100'],
            'restaurant' => [__('Quán ăn'), 'restaurants.show', 'bg-sky-100 text-sky-900 dark:bg-sky-950 dark:text-sky-100'],
            'food' => [__('Thực phẩm'), 'foods.show', 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-100'],
        ];
        [$label, $itemRoute, $badgeClass] = $categories[$type];
    @endphp

    <nav class="mb-4 flex flex-wrap gap-2" aria-label="{{ __('Loại yêu thích') }}">
        @foreach($categories as $key => [$tabLabel])
            <a href="{{ route('favorites.index', ['type' => $key]) }}" class="{{ $type === $key ? 'btn' : 'btn-secondary' }}"
                @if($type === $key) aria-current="page" @endif>{{ $tabLabel }}</a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('favorites.index') }}" class="card mb-5 flex flex-wrap items-end gap-3">
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="min-w-0 flex-1">
            <label for="favorite-query" class="label">{{ __('Tìm theo tên') }}</label>
            <input id="favorite-query" class="input" type="search" name="q" value="{{ $term }}" maxlength="100">
        </div>
        <button class="btn">{{ __('Lọc') }}</button>
        @if($term !== '')
            <a class="btn-secondary" href="{{ route('favorites.index', ['type' => $type]) }}">{{ __('Làm mới') }}</a>
        @endif
    </form>

    @if($favorites->isEmpty())
        <p class="empty-state">{{ $term === '' ? __('Chưa có mục yêu thích.') : __('Không tìm thấy mục yêu thích phù hợp.') }}</p>
    @else
        <ul class="grid gap-3">
            @foreach($favorites as $favorite)
                @continue(!$favorite->favoritable)
                @php($item = $favorite->favoritable)
                <li class="card flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a class="font-bold" href="{{ route($itemRoute, $item) }}">{{ $type === 'restaurant' ? $item->name : __($item->name) }}</a>
                        <span class="ml-2 inline-block rounded-md px-2 py-1 text-xs font-semibold {{ $badgeClass }}">{{ $label }}</span>
                    </div>
                    @if($type === 'food')
                        <x-favorite-button :item="$item" type="food" />
                    @else
                        <x-catalog-actions :item="$item" />
                    @endif
                </li>
            @endforeach
        </ul>
        <div class="mt-5">{{ $favorites->links() }}</div>
    @endif
</x-app-layout>
