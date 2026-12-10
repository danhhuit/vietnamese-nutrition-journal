<x-app-layout>
    <x-slot name="header"><h1>{{ __('Danh sách yêu thích') }}</h1></x-slot>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($favorites as $favorite)
            @php
                $item = $favorite->favoritable;
                [$label, $itemRoute] = match (true) {
                    $item instanceof \App\Models\Dish => ['Món ăn', 'dishes.show'],
                    $item instanceof \App\Models\Restaurant => ['Quán ăn', 'restaurants.show'],
                    default => ['Thực phẩm', 'foods.show'],
                };
            @endphp
            <article class="card search-result-card">
                <a class="catalog-card-link" href="{{ route($itemRoute, $item) }}">
                    <h2 class="panel-title">{{ $item->name }}</h2>
                    <p class="badge mt-3">{{ __($label) }}</p>
                </a>
                @if($itemRoute === 'foods.show')
                    <x-favorite-button :item="$item" type="food" />
                @else
                    <x-catalog-actions :item="$item" />
                @endif
            </article>
        @empty
            <p class="empty-state">{{ __('Chưa có mục yêu thích.') }}</p>
        @endforelse
    </div>
</x-app-layout>
