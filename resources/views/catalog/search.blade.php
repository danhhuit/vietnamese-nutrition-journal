<x-app-layout>
    <x-slot name="header"><h1>{{ __('Tìm kiếm thông minh') }}</h1></x-slot>
    <form class="card form-toolbar mb-8">
        <x-catalog-query id="search-query" :value="$query" :label="__('Từ khóa')" :placeholder="__('Gõ không dấu vẫn tìm được')" />
        <button class="btn">{{ __('Tìm') }}</button>
    </form>
    @foreach([['Món ăn', $dishes, 'dishes.show'], ['Thực phẩm', $foods, 'foods.show'], ['Quán ăn', $restaurants, 'restaurants.show']] as [$title, $collection, $route])
        <section class="mb-8">
            <h2 class="panel-title mb-3">{{ __($title) }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($collection as $item)
                    <article class="card search-result-card">
                        <a class="catalog-card-link" href="{{ route($route, $item) }}">
                            <h3 class="panel-title">{{ $item->name }}</h3>
                            @isset($item->calories)<p class="nutrition-value mt-1">{{ round($item->calories) }} Kcal</p>@endisset
                            @isset($item->address)<p class="text-muted text-sm">{{ $item->address }}</p>@endisset
                        </a>
                        @if($route !== 'foods.show')<x-catalog-actions :item="$item" />@endif
                    </article>
                @empty
                    <p class="empty-state">{{ __('Không có kết quả.') }}</p>
                @endforelse
            </div>
        </section>
    @endforeach
</x-app-layout>
