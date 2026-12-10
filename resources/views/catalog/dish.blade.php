<x-app-layout>
    <x-slot name="header">
        <h1 class="text-3xl font-black">{{ __($dish->name) }}</h1>
    </x-slot>

    <x-catalog-image :item="$dish" detail />
    <div class="catalog-detail-actions mb-5 flex flex-wrap items-center gap-3">
        <x-catalog-actions :item="$dish" :grams="$grams" />
        <a class="btn-secondary" download href="{{ route('dishes.pdf', ['dish' => $dish, ...($grams >= 1 && $grams <= 3000 ? ['grams' => $grams] : [])]) }}">{{ __('Tải PDF dinh dưỡng') }}</a>
    </div>


    <section class="card mb-6" aria-labelledby="dish-overview">
        <h2 id="dish-overview" class="panel-title">{{ __('Tổng quan') }}</h2>
        <p class="mt-2">{{ $dish->overview() ?? __('Chưa có mô tả cho món này.') }}</p>
        <p class="mt-2">{{ __('Một khẩu phần tham khảo :grams g cung cấp khoảng :calories kcal.', [
            'grams' => $dish->serving_grams,
            'calories' => round($dish->calories),
        ]) }}</p>
        @if($dish->ingredients->isNotEmpty())
            <p class="mt-2">{{ __('Nguyên liệu đã đối chiếu: :items', ['items' => $dish->ingredients->pluck('name')->map(fn ($name) => __($name))->join(', ')]) }}</p>
        @endif
    </section>

    @if($hasAllergy)
        <div class="mb-5 rounded-xl border border-zinc-500 bg-zinc-100 p-4 font-bold dark:bg-zinc-800">{{ __('Món này chứa thành phần trùng với dị ứng trong hồ sơ của bạn.') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="card lg:col-span-2">
            <form x-data="{ grams: {{ (float) $grams }} }" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="label">{{ __('Khẩu phần (gram)') }}</label>
                    <input x-model.number="grams" name="grams" type="number" min="1" class="input">
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($units as $unit)
                        <button type="button" @click="grams={{ (float) $unit->grams }}" class="badge">{{ __($unit->name_vi) }}</button>
                    @endforeach
                </div>
                <button class="btn">{{ __('Quy đổi') }}</button>
            </form>

            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach(['calories'=>'kcal','protein_g'=>'Đạm','fat_g'=>'Chất béo','carb_g'=>'Tinh bột','fiber_g'=>'Chất xơ','sodium_mg'=>'Natri','sugar_g'=>'Đường'] as $key=>$label)
                    <div class="rounded-xl bg-zinc-100 p-3 text-zinc-950 dark:bg-zinc-800 dark:text-zinc-100">
                        <small>{{ __($label) }}</small>
                        <div class="text-2xl font-black">{{ $nutrition[$key] }}{{ $key === 'calories' ? '' : ($key === 'sodium_mg' ? 'mg' : 'g') }}</div>
                    </div>
                @endforeach
            </div>

            <h2 class="mt-7 text-xl font-bold">{{ __('Nguyên liệu tham khảo') }}</h2>
            <ul class="mt-2 list-disc pl-5">
                @forelse($dish->ingredients as $ingredient)
                    <li>{{ __($ingredient->name) }} — {{ $ingredient->pivot->grams }}g</li>
                @empty<li>{{ __('Chưa đối chiếu công thức nguyên liệu cho món này.') }}</li>@endforelse
            </ul>
            <div class="mt-4 flex gap-2">
                @if($dish->is_low_calorie)<span class="badge">{{ __('Ít calo') }}</span>@endif
                @if($dish->is_low_sodium)<span class="badge">{{ __('Ít muối') }}</span>@endif
                @if($dish->is_high_protein)<span class="badge">{{ __('Giàu đạm') }}</span>@endif
                @if($dish->is_vegetarian)<span class="badge">{{ __('Món chay') }}</span>@endif
            </div>
        </section>

        <aside class="space-y-4">
            <div class="card">
                <h2 class="font-bold">{{ __('Có ở quán nào?') }}</h2>
                @forelse($dish->restaurants as $restaurant)
                    <a class="mt-3 block rounded-xl border border-emerald-100 bg-emerald-50 p-3 text-zinc-950 transition hover:border-emerald-300 hover:bg-emerald-100 hover:no-underline dark:border-emerald-900 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:border-emerald-700 dark:hover:bg-zinc-700" href="{{ route('restaurants.show', $restaurant) }}">
                        <strong>{{ $restaurant->name }}</strong>
                        <div class="mt-1 text-sm text-zinc-700 dark:text-zinc-300">{{ $restaurant->pivot->price > 0 ? number_format($restaurant->pivot->price).'đ' : __('Chưa rõ giá') }} · {{ $restaurant->area }}</div>
                    </a>
                @empty
                    <p class="mt-2 text-zinc-600 dark:text-zinc-300">{{ __('Chưa có quán bán món này trong dữ liệu đã xác minh.') }}</p>
                @endforelse
                <a class="btn-secondary mt-4 w-full" href="{{ route('restaurants.google', ['dish' => $dish->name, 'preference' => 'vietnamese']) }}">{{ __('Tìm quán quanh tôi') }}</a>
            </div>

            @auth
                <div class="card">
                    <form method="POST" action="{{ route('journal.store') }}" data-nutrition-ajax>
                        @csrf
                        <input type="hidden" name="dish_id" value="{{ $dish->id }}">
                        <input type="hidden" name="logged_on" value="{{ now()->toDateString() }}">
                        <label class="label" for="dish-meal">{{ __('Bữa ăn') }}</label>
                        <select id="dish-meal" name="meal_type" class="input"><option value="breakfast">{{ __('Sáng') }}</option><option value="lunch">{{ __('Trưa') }}</option><option value="dinner">{{ __('Tối') }}</option><option value="snack">{{ __('Phụ') }}</option></select>
                        <label class="label mt-3" for="dish-quantity">{{ __('Số khẩu phần') }}</label>
                        <input id="dish-quantity" name="quantity" value="1" type="number" step="0.1" class="input">
                        <button class="btn mt-4 w-full">{{ __('Đã ăn món này') }}</button>
                    </form>

                </div>
            @endauth
        </aside>
    </div>
</x-app-layout>
