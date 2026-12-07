@php($restaurantSlides = collect(config('home_media.restaurants'))->map(fn ($media) => ['media' => $media, 'restaurant' => isset($media['restaurant']) ? $featuredRestaurants->firstWhere('name', $media['restaurant']) : null]))
@php($dishSlides = collect(config('home_media.dishes'))->map(fn ($media) => ['media' => $media, 'dish' => isset($media['dish']) ? $promotedDishes->firstWhere('name', $media['dish']) : null]))

<section class="mt-12" aria-labelledby="featured-heading">
    <div class="mb-6 flex items-end justify-between gap-4"><div><p class="text-sm font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-300">Khám phá gần bạn</p><h2 id="featured-heading" class="mt-2 text-3xl font-extrabold">Quán ăn nổi bật</h2></div><a class="btn-secondary" href="{{ route('restaurants.index') }}">Xem tất cả quán</a></div>
    <div x-data="nutritionSlider({{ $restaurantSlides->count() }}, 5500)" x-init="start()" @mouseenter="stop()" @mouseleave="start()" @keydown.left.prevent="prev()" @keydown.right.prevent="next()" class="group relative h-[22rem] overflow-hidden rounded-3xl border border-emerald-100 bg-white sm:h-[27rem] lg:h-[30rem] dark:border-emerald-950 dark:bg-zinc-900">
        @foreach($restaurantSlides as $index => $slide)
            @php($media = $slide['media'])
            @php($restaurant = $slide['restaurant'])
            <article x-cloak :class="current === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 pointer-events-none z-0'" :aria-hidden="(current !== {{ $index }}).toString()" :inert="current !== {{ $index }} ? true : null" class="absolute inset-0 grid h-full grid-rows-[42%_58%] transition-opacity duration-700 ease-in-out md:grid-cols-2 md:grid-rows-1">
                <img src="{{ asset($media['image']) }}" alt="{{ $media['name'] }}" class="h-full min-h-0 w-full object-cover object-center" width="640" height="400" loading="lazy">
                <div class="flex min-h-0 flex-col justify-center overflow-y-auto p-6 pb-12 sm:p-10 sm:pb-12">
                    @if($restaurant)
                        <span class="badge w-fit">{{ $restaurant->area }}</span><h3 class="mt-3 text-2xl font-extrabold sm:text-3xl">{{ $restaurant->name }}</h3><p class="mt-2 text-sm text-zinc-600 sm:text-base dark:text-zinc-300">{{ $restaurant->address }}</p><p class="mt-2 text-sm font-semibold text-emerald-800 dark:text-emerald-200">{{ $restaurant->dishes_count }} món đang giới thiệu</p><a class="btn mt-4 w-fit" href="{{ route('restaurants.show', $restaurant) }}">Xem quán và thực đơn</a>
                    @else
                        <span class="badge w-fit">Ảnh tham khảo</span><h3 class="mt-3 text-2xl font-extrabold sm:text-3xl">{{ $media['name'] }}</h3><p class="mt-2 text-sm text-zinc-600 sm:text-base dark:text-zinc-300">Khám phá các địa chỉ món Việt đã đối chiếu.</p><a class="btn mt-4 w-fit" href="{{ route('restaurants.index') }}">Tìm quán phù hợp</a>
                    @endif
                </div>
            </article>
        @endforeach
        <button type="button" @click="prev()" class="absolute left-3 top-1/2 z-30 rounded-full bg-[#2A8627] px-4 py-2 font-bold text-white shadow-lg" aria-label="Quán trước">‹</button>
        <button type="button" @click="next()" class="absolute right-3 top-1/2 z-30 rounded-full bg-[#2A8627] px-4 py-2 font-bold text-white shadow-lg" aria-label="Quán tiếp theo">›</button>
        <div class="absolute bottom-4 left-0 right-0 z-30 flex justify-center gap-2" role="tablist" aria-label="Chọn quán nổi bật">@foreach($restaurantSlides as $index => $slide)<button type="button" @click="goTo({{ $index }})" :class="current === {{ $index }} ? 'w-9 bg-[#2A8627]' : 'w-5 bg-zinc-300'" :aria-pressed="(current === {{ $index }}).toString()" class="h-2 rounded-full transition-all duration-300" aria-label="{{ $slide['media']['name'] }}"></button>@endforeach</div>
    </div>
</section>

<section class="mt-12" aria-labelledby="promoted-dishes-heading">
    <div class="mb-6 flex items-end justify-between gap-4"><div><p class="text-sm font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-300">Gợi ý hôm nay</p><h2 id="promoted-dishes-heading" class="mt-2 text-3xl font-extrabold">Món Việt được yêu thích</h2></div><a class="btn-secondary" href="{{ route('dishes.index') }}">Xem tất cả món</a></div>
    <div x-data="nutritionSlider({{ $dishSlides->count() }}, 5000)" x-init="start()" @mouseenter="stop()" @mouseleave="start()" @keydown.left.prevent="prev()" @keydown.right.prevent="next()" class="group relative h-[22rem] overflow-hidden rounded-3xl bg-[#205f21] text-white sm:h-[27rem] lg:h-[30rem]">
        @foreach($dishSlides as $index => $slide)
            @php($media = $slide['media'])
            @php($dish = $slide['dish'])
            <article x-cloak :class="current === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 pointer-events-none z-0'" :aria-hidden="(current !== {{ $index }}).toString()" :inert="current !== {{ $index }} ? true : null" class="absolute inset-0 grid h-full grid-rows-[58%_42%] transition-opacity duration-700 ease-in-out md:grid-cols-2 md:grid-rows-1">
                <div class="flex min-h-0 flex-col justify-center overflow-y-auto p-6 pb-12 sm:p-10 sm:pb-12">
                    @if($dish)
                        <p class="text-sm font-bold uppercase tracking-widest text-emerald-100">Một khẩu phần {{ number_format($dish->serving_grams) }} g</p><h3 class="mt-2 text-2xl font-extrabold sm:text-4xl">{{ $dish->name }}</h3><p class="mt-2 text-sm text-emerald-50 sm:text-base">{{ $dish->description }}</p><div class="mt-3 flex flex-wrap gap-2"><span class="rounded-full bg-white/15 px-3 py-1 text-sm">{{ number_format($dish->calories) }} Kcal</span><span class="rounded-full bg-white/15 px-3 py-1 text-sm">{{ number_format($dish->protein_g, 1) }} g protein</span></div><a class="mt-4 w-fit rounded-lg bg-white px-5 py-3 font-bold text-emerald-900 transition hover:bg-emerald-50 hover:no-underline" href="{{ route('dishes.show', $dish) }}">Xem dinh dưỡng món</a>
                    @else
                        <p class="text-sm font-bold uppercase tracking-widest text-emerald-100">Hình ảnh món Việt</p><h3 class="mt-2 text-2xl font-extrabold sm:text-4xl">{{ $media['name'] }}</h3><p class="mt-2 text-sm text-emerald-50 sm:text-base">Khám phá kho món Việt và chọn khẩu phần phù hợp.</p><a class="mt-4 w-fit rounded-lg bg-white px-5 py-3 font-bold text-emerald-900" href="{{ route('dishes.index') }}">Khám phá món Việt</a>
                    @endif
                </div>
                <img src="{{ asset($media['image']) }}" alt="{{ $media['name'] }}" class="h-full min-h-0 w-full object-cover object-center" width="640" height="400" loading="lazy">
            </article>
        @endforeach
        <button type="button" @click="prev()" class="absolute left-3 top-1/2 z-30 rounded-full bg-white px-4 py-2 font-bold text-emerald-900 shadow-lg" aria-label="Món trước">‹</button>
        <button type="button" @click="next()" class="absolute right-3 top-1/2 z-30 rounded-full bg-white px-4 py-2 font-bold text-emerald-900 shadow-lg" aria-label="Món tiếp theo">›</button>
        <div class="absolute bottom-4 left-0 right-0 z-30 flex justify-center gap-2" role="tablist" aria-label="Chọn món quảng bá">@foreach($dishSlides as $index => $slide)<button type="button" @click="goTo({{ $index }})" :class="current === {{ $index }} ? 'w-9 bg-white' : 'w-5 bg-white/40'" :aria-pressed="(current === {{ $index }}).toString()" class="h-2 rounded-full transition-all duration-300" aria-label="{{ $slide['media']['name'] }}"></button>@endforeach</div>
    </div>
</section>
