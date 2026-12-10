<x-app-layout><x-slot name="header"><h1 class="text-3xl font-bold">{{ $restaurant->name }}</h1><p>{{ $restaurant->address }}</p></x-slot>

    <x-catalog-image :item="$restaurant" detail />
    <section class="card mb-6" aria-labelledby="restaurant-overview">
        <h2 id="restaurant-overview" class="panel-title">{{ __('Tổng quan') }}</h2>
        @php($dishNames = $restaurant->dishes->pluck('name')->map(fn ($name) => __($name))->join(', '))
        <p class="mt-2">{{ trans('catalog_overviews.restaurants')[$restaurant->name]
            ?? ($dishNames !== '' ? __('Món đã đối chiếu tại quán: :dishes.', ['dishes' => $dishNames]) : __('Chưa có mô tả cho quán này.')) }}</p>
        <dl class="mt-4 grid gap-3 sm:grid-cols-2">
            @foreach([
                __('Địa chỉ') => $restaurant->address,
                __('Khu vực') => $restaurant->area,
                __('Giờ mở cửa') => $restaurant->opening_hours,
                __('Món đã đối chiếu') => $dishNames,
            ] as $label => $value)
                <div>
                    <dt class="font-semibold">{{ $label }}</dt>
                    <dd>{{ filled($value) ? $value : __('Chưa có dữ liệu') }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
    <div class="mb-6 flex flex-wrap gap-3"><a target="_blank" rel="noopener" class="btn" href="{{ $restaurant->mapsUrl() }}">{{ __('Mở bản đồ và chỉ đường') }}</a>@if($restaurant->source_url)<a target="_blank" rel="noopener" class="btn-secondary" href="{{ $restaurant->source_url }}">{{ __('Nguồn địa chỉ') }}</a>@endif @if($restaurant->phone)<a class="btn-secondary" href="tel:{{ $restaurant->phone }}">{{ $restaurant->phone }}</a>@endif <div class="catalog-detail-actions"><x-catalog-actions :item="$restaurant" /></div></div>@if($restaurant->embedMapUrl())<iframe class="mb-6 h-72 w-full rounded-xl border border-zinc-200 dark:border-zinc-700" loading="lazy" title="{{ __('Bản đồ :name', ['name' => $restaurant->name]) }}" src="{{ $restaurant->embedMapUrl() }}"></iframe>@endif<h2 class="panel-title mb-4">{{ __('Món đã đối chiếu') }}</h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach($restaurant->dishes as $dish)<article class="card"><div class="flex flex-wrap items-center justify-between gap-2"><a class="font-bold underline" href="{{ route('dishes.show',$dish) }}">{{ __($dish->name) }}</a><span>{{ $dish->pivot->price > 0 ? number_format($dish->pivot->price).'đ' : __('Chưa rõ giá') }}</span></div><p class="mt-2">{{ round($dish->calories) }} {{ __('kcal ước tính') }} · P {{ $dish->protein_g }}g</p>@auth<form class="mt-3" method="POST" action="{{ route('journal.store') }}" data-nutrition-ajax>@csrf<input type="hidden" name="dish_id" value="{{ $dish->id }}"><input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}"><input type="hidden" name="quantity" value="1"><input type="hidden" name="logged_on" value="{{ today()->toDateString() }}"><select aria-label="{{ __('Bữa ăn') }}" name="meal_type" class="input"><option value="breakfast">{{ __('Sáng') }}</option><option value="lunch">{{ __('Trưa') }}</option><option value="dinner">{{ __('Tối') }}</option><option value="snack">{{ __('Phụ') }}</option></select><button class="btn mt-2 w-full">{{ __('Đã ăn') }}</button></form>@endauth<x-catalog-actions :item="$dish" /></article>@endforeach</div><p class="card text-muted mt-6 text-sm">@if($restaurant->data_updated_at){{ __('Ngày đối chiếu địa chỉ: :date.', ['date' => $restaurant->data_updated_at->format('d/m/Y')]) }} @endif{{ __('Kiểm tra ghim trên bản đồ trước khi di chuyển. Giá và dinh dưỡng là số liệu tham khảo.') }}</p></x-app-layout>
