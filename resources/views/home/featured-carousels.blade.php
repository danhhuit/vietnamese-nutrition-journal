@php($restaurantSlides = collect(config('home_media.restaurants'))->map(fn ($media) => ['media' => $media, 'restaurant' => isset($media['restaurant']) ? $featuredRestaurants->firstWhere('name', $media['restaurant']) : null]))
@php($dishSlides = collect(config('home_media.dishes'))->map(fn ($media) => ['media' => $media, 'dish' => isset($media['dish']) ? $promotedDishes->firstWhere('name', $media['dish']) : null]))
@php($restaurantCount = $restaurantSlides->count())
@php($dishCount = $dishSlides->count())
<section class="mt-12" aria-labelledby="featured-heading">
    <div class="mb-6 flex items-end justify-between gap-4"><div><p class="text-sm font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-300">Khám phá gần bạn</p><h2 id="featured-heading" class="mt-2 text-3xl font-extrabold">Quán ăn nổi bật</h2></div><a class="btn-secondary" href="{{ route('restaurants.index') }}">Xem tất cả quán</a></div>
    <div x-data="{ current: 0, timer: null, start(){ this.stop(); this.timer=setInterval(() => this.current=(this.current+1)%{{ $restaurantCount }}, 5500) }, stop(){ if(this.timer) clearInterval(this.timer) } }" x-init="start()" @mouseenter="stop()" @mouseleave="start()" class="relative overflow-hidden rounded-3xl border border-emerald-100 bg-white dark:border-emerald-950 dark:bg-zinc-900">
        @foreach($restaurantSlides as $index => $slide)
            @php($media = $slide['media'])
            @php($restaurant = $slide['restaurant'])
            <article x-show="current === {{ $index }}" x-cloak x-transition.opacity.duration.500ms class="grid min-h-80 md:grid-cols-2">
                <img src="{{ asset($media['image']) }}" alt="{{ $media['name'] }}" class="h-64 w-full object-cover md:h-full" width="640" height="400" loading="lazy">
                @if($restaurant)
                    <div class="flex flex-col justify-center p-8 sm:p-10"><span class="badge w-fit">{{ $restaurant->area }}</span><h3 class="mt-4 text-3xl font-extrabold">{{ $restaurant->name }}</h3><p class="mt-3 text-zinc-600 dark:text-zinc-300">{{ $restaurant->address }}</p><p class="mt-3 text-sm font-semibold text-emerald-800 dark:text-emerald-200">{{ $restaurant->dishes_count }} món đang giới thiệu</p><a class="btn mt-6 w-fit" href="{{ route('restaurants.show', $restaurant) }}">Xem quán và thực đơn</a></div>
                @else
                    <div class="flex flex-col justify-center p-8 sm:p-10"><span class="badge w-fit">Ảnh tham khảo</span><h3 class="mt-4 text-3xl font-extrabold">{{ $media['name'] }}</h3><p class="mt-3 text-zinc-600 dark:text-zinc-300">Khám phá thêm các địa chỉ món Việt trong danh sách quán đã đối chiếu.</p><a class="btn mt-6 w-fit" href="{{ route('restaurants.index') }}">Tìm quán phù hợp</a></div>
                @endif
            </article>
        @endforeach
        <div class="absolute bottom-5 right-5 flex gap-2" role="tablist" aria-label="Chọn quán nổi bật">@foreach($restaurantSlides as $index => $slide)<button type="button" @click="current={{ $index }}; start()" class="h-2.5 w-8 rounded-full bg-emerald-200 transition" :class="current === {{ $index }} ? 'bg-[#2A8627] w-12' : ''" aria-label="{{ $slide['media']['name'] }}"></button>@endforeach</div>
    </div>
</section>

<section class="mt-12" aria-labelledby="promoted-dishes-heading">
    <div class="mb-6 flex items-end justify-between gap-4"><div><p class="text-sm font-bold uppercase tracking-widest text-emerald-700 dark:text-emerald-300">Gợi ý hôm nay</p><h2 id="promoted-dishes-heading" class="mt-2 text-3xl font-extrabold">Món Việt được yêu thích</h2></div><a class="btn-secondary" href="{{ route('dishes.index') }}">Xem tất cả món</a></div>
    <div x-data="{ current: 0, timer: null, start(){ this.stop(); this.timer=setInterval(() => this.current=(this.current+1)%{{ $dishCount }}, 5000) }, stop(){ if(this.timer) clearInterval(this.timer) } }" x-init="start()" @mouseenter="stop()" @mouseleave="start()" class="relative overflow-hidden rounded-3xl bg-[#205f21] text-white">
        @foreach($dishSlides as $index => $slide)
            @php($media = $slide['media'])
            @php($dish = $slide['dish'])
            <article x-show="current === {{ $index }}" x-cloak x-transition.opacity.duration.500ms class="grid min-h-80 items-center md:grid-cols-2">
                @if($dish)
                    <div class="p-8 sm:p-10"><p class="text-sm font-bold uppercase tracking-widest text-emerald-100">Một khẩu phần {{ number_format($dish->serving_grams) }} g</p><h3 class="mt-3 text-4xl font-extrabold">{{ $dish->name }}</h3><p class="mt-4 max-w-xl text-emerald-50">{{ $dish->description }}</p><div class="mt-5 flex flex-wrap gap-2"><span class="rounded-full bg-white/15 px-3 py-1 text-sm">{{ number_format($dish->calories) }} Kcal</span><span class="rounded-full bg-white/15 px-3 py-1 text-sm">{{ number_format($dish->protein_g, 1) }} g protein</span></div><a class="mt-6 inline-flex rounded-lg bg-white px-5 py-3 font-bold text-emerald-900 transition hover:bg-emerald-50 hover:no-underline" href="{{ route('dishes.show', $dish) }}">Xem dinh dưỡng món</a></div>
                @else
                    <div class="p-8 sm:p-10"><p class="text-sm font-bold uppercase tracking-widest text-emerald-100">Hình ảnh món Việt</p><h3 class="mt-3 text-4xl font-extrabold">{{ $media['name'] }}</h3><p class="mt-4 max-w-xl text-emerald-50">Khám phá kho dữ liệu món Việt và chọn món có thông tin dinh dưỡng phù hợp với bạn.</p><a class="mt-6 inline-flex rounded-lg bg-white px-5 py-3 font-bold text-emerald-900 transition hover:bg-emerald-50 hover:no-underline" href="{{ route('dishes.index') }}">Khám phá món Việt</a></div>
                @endif
                <img src="{{ asset($media['image']) }}" alt="{{ $media['name'] }}" class="h-64 w-full object-cover md:h-80" width="640" height="400" loading="lazy">
            </article>
        @endforeach
        <div class="absolute bottom-5 right-5 flex gap-2" role="tablist" aria-label="Chọn món quảng bá">@foreach($dishSlides as $index => $slide)<button type="button" @click="current={{ $index }}; start()" class="h-2.5 w-8 rounded-full bg-white/35 transition" :class="current === {{ $index }} ? 'bg-white w-12' : ''" aria-label="{{ $slide['media']['name'] }}"></button>@endforeach</div>
    </div>
</section>
