<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-black">{{ __('Món ăn Việt') }}</h1></x-slot>
    <form data-list-filter class="card mb-6 grid items-end gap-3 sm:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto_auto]">
        <div><label class="label" for="dish-query">{{ __('Từ khóa') }}</label><x-catalog-query id="dish-query" type="dish" :value="request('q')" :placeholder="__('Phở bò, bún chả...')" /></div>
        <div><label class="label" for="dish-sort">{{ __('Sắp xếp') }}</label><select id="dish-sort" name="sort" class="input"><option value="favorites">{{ __('Yêu thích nhiều nhất') }}</option>@if(config('catalog_features.show_share_stats'))<option value="shares" @selected(request('sort') === 'shares')>{{ __('Chia sẻ nhiều nhất') }}</option>@endif<option value="name_asc" @selected(request('sort') === 'name_asc')>{{ __('Tên A–Z') }}</option><option value="name_desc" @selected(request('sort') === 'name_desc')>{{ __('Tên Z–A') }}</option><option value="calories_asc" @selected(request('sort') === 'calories_asc')>{{ __('Năng lượng tăng dần') }}</option><option value="calories_desc" @selected(request('sort') === 'calories_desc')>{{ __('Năng lượng giảm dần') }}</option><option value="protein_desc" @selected(request('sort') === 'protein_desc')>{{ __('Protein giảm dần') }}</option><option value="popular" @selected(request('sort') === 'popular')>{{ __('Phổ biến nhất') }}</option></select></div>
        <div class="filter-options col-span-full flex flex-nowrap gap-1 overflow-x-auto whitespace-nowrap sm:col-span-1 sm:gap-2"><label class="inline-flex shrink-0 items-center gap-1 !px-2"><input type="checkbox" name="low_calorie" value="1" @checked(request('low_calorie'))> {{ __('Ít calo') }}</label><label class="inline-flex shrink-0 items-center gap-1 !px-2"><input type="checkbox" name="high_protein" value="1" @checked(request('high_protein'))> {{ __('Giàu đạm') }}</label><label class="inline-flex shrink-0 items-center gap-1 !px-2"><input type="checkbox" name="vegetarian" value="1" @checked(request('vegetarian'))> {{ __('Món chay') }}</label></div>
        <div class="flex gap-2 whitespace-nowrap sm:justify-end"><button class="btn">{{ __('Lọc') }}</button><a class="btn-secondary" href="{{ route('dishes.index') }}">{{ __('Làm mới') }}</a></div>
    </form>
    <div data-list-skeleton hidden class="mb-4 hidden grid animate-pulse gap-4 sm:grid-cols-2 lg:grid-cols-3" role="status" aria-label="Đang lọc món"><div class="h-32 rounded-xl bg-emerald-100 dark:bg-zinc-800"></div><div class="h-32 rounded-xl bg-emerald-100 dark:bg-zinc-800"></div><div class="h-32 rounded-xl bg-emerald-100 dark:bg-zinc-800"></div></div>
    <p class="mb-4 font-semibold">{{ trans_choice(':count kết quả', $dishes->total(), ['count' => $dishes->total()]) }}</p>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse($dishes as $dish)
        <article class="catalog-card catalog-card-with-actions group">
            <a class="catalog-card-link" href="{{ route('dishes.show',$dish) }}">
            <x-catalog-image :item="$dish" />
            <div class="p-5"><div class="flex items-start justify-between gap-3"><h2 class="panel-title">{{ __($dish->name) }}</h2><span class="badge shrink-0">{{ round($dish->calories) }} Kcal</span></div><p class="text-muted mt-2 line-clamp-2 text-sm">{{ $dish->overview() }}</p><p class="mt-4 border-t border-orange-100 pt-3 text-sm font-semibold text-[#735943] dark:border-zinc-700 dark:text-zinc-300">P {{ $dish->protein_g }}g · F {{ $dish->fat_g }}g · C {{ $dish->carb_g }}g</p></div>
            </a>
            <x-catalog-actions :item="$dish" />
        </article>
    @empty<div class="empty-state">{{ __('Không tìm thấy món ăn phù hợp.') }}</div>@endforelse</div>
    <div class="mt-5">{{ $dishes->links() }}</div>
</x-app-layout>
