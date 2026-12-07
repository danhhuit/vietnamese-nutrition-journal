<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-black">{{ __('Món ăn Việt') }}</h1></x-slot>
    <form data-list-filter class="card mb-6 grid items-end gap-3 md:grid-cols-2 lg:grid-cols-4">
        <div><label class="label" for="dish-query">{{ __('Từ khóa') }}</label><input id="dish-query" name="q" class="input" value="{{ request('q') }}" placeholder="{{ __('Phở bò, bún chả...') }}"></div>
        <div><label class="label" for="dish-sort">{{ __('Sắp xếp') }}</label><select id="dish-sort" name="sort" class="input"><option value="name_asc">{{ __('Tên A–Z') }}</option><option value="name_desc" @selected(request('sort') === 'name_desc')>{{ __('Tên Z–A') }}</option><option value="calories_asc" @selected(request('sort') === 'calories_asc')>{{ __('Năng lượng tăng dần') }}</option><option value="calories_desc" @selected(request('sort') === 'calories_desc')>{{ __('Năng lượng giảm dần') }}</option><option value="protein_desc" @selected(request('sort') === 'protein_desc')>{{ __('Protein giảm dần') }}</option><option value="popular" @selected(request('sort') === 'popular')>{{ __('Phổ biến nhất') }}</option></select></div>
        <div class="flex flex-wrap gap-3"><label><input type="checkbox" name="low_calorie" value="1" @checked(request('low_calorie'))> {{ __('Ít calo') }}</label><label><input type="checkbox" name="high_protein" value="1" @checked(request('high_protein'))> {{ __('Giàu đạm') }}</label><label><input type="checkbox" name="vegetarian" value="1" @checked(request('vegetarian'))> {{ __('Món chay') }}</label></div>
        <div class="flex gap-2"><button class="btn">{{ __('Lọc') }}</button><a class="btn-secondary" href="{{ route('dishes.index') }}">{{ __('Làm mới') }}</a></div>
    </form>
    <div data-list-skeleton hidden class="mb-4 hidden grid animate-pulse gap-4 sm:grid-cols-2 lg:grid-cols-3" role="status" aria-label="Đang lọc món"><div class="h-32 rounded-xl bg-emerald-100 dark:bg-zinc-800"></div><div class="h-32 rounded-xl bg-emerald-100 dark:bg-zinc-800"></div><div class="h-32 rounded-xl bg-emerald-100 dark:bg-zinc-800"></div></div>
    <p class="mb-4 font-semibold">{{ trans_choice(':count kết quả', $dishes->total(), ['count' => $dishes->total()]) }}</p>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse($dishes as $dish)
        @php($dishImage = collect(config('home_media.dishes'))->firstWhere('dish', $dish->name)['image'] ?? null)
        <a class="catalog-card group" href="{{ route('dishes.show',$dish) }}">
            @if($dishImage)<img src="{{ asset($dishImage) }}" alt="" class="catalog-card-image" loading="lazy" width="480" height="280">@else<div class="catalog-card-placeholder" aria-hidden="true">{{ mb_substr($dish->name, 0, 1) }}</div>@endif
            <div class="p-5"><div class="flex items-start justify-between gap-3"><h2 class="text-lg font-extrabold group-hover:text-[#d9551d]">{{ $dish->name }}</h2><span class="badge shrink-0">{{ round($dish->calories) }} Kcal</span></div><p class="text-muted mt-2 line-clamp-2 text-sm">{{ $dish->description }}</p><p class="mt-4 border-t border-orange-100 pt-3 text-sm font-semibold text-[#735943] dark:border-zinc-700 dark:text-zinc-300">P {{ $dish->protein_g }}g · F {{ $dish->fat_g }}g · C {{ $dish->carb_g }}g</p></div>
        </a>
    @empty<div class="card sm:col-span-2 lg:col-span-3">{{ __('Không tìm thấy món ăn phù hợp.') }}</div>@endforelse</div>
    <div class="mt-5">{{ $dishes->links() }}</div>
</x-app-layout>
