@php($heroImages = config('home_media.hero'))
@php($slides = [
    [__('Ăn ngon, hiểu rõ mỗi ngày.'), __('Tra cứu dinh dưỡng món Việt và chọn bữa ăn phù hợp với bạn.'), route('foods.index'), __('Khám phá thực phẩm'), asset($heroImages[0])],
    [__('Món Việt, chọn theo cách của bạn.'), __('So sánh năng lượng và khẩu phần trước khi quyết định ăn gì.'), route('dishes.index'), __('Xem món Việt'), asset($heroImages[1])],
    [__('Tìm quán ngon quanh bạn.'), __('Khám phá địa chỉ và thực đơn, rồi kiểm tra vị trí trên bản đồ.'), route('restaurants.index'), __('Tìm quán ăn'), asset($heroImages[2])],
    [__('Ghi lại từng bữa ăn.'), __('Theo dõi bốn bữa trong ngày cùng tiến độ năng lượng và dưỡng chất.'), auth()->check() ? route('journal.index') : route('register'), __('Bắt đầu ghi chép'), asset($heroImages[3])],
    [__('Hiểu cơ thể của mình.'), __('Tính nhu cầu năng lượng để đặt mục tiêu thực tế cho mỗi ngày.'), route('calculator'), __('Mở công cụ'), asset($heroImages[4])],
])
<section x-data="nutritionSlider({{ count($slides) }}, 5500)" x-init="start()" @mouseenter="stop()" @mouseleave="start()" @keydown.left.prevent="prev()" @keydown.right.prevent="next()" class="hero-stage relative overflow-hidden rounded-[2rem]" aria-label="{{ __('Giới thiệu tính năng') }}">
    <div class="relative h-[41rem] sm:h-[37rem] lg:h-[30rem]">
        @foreach($slides as $index => [$title, $description, $url, $action, $image])
            <article x-cloak :class="current === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 pointer-events-none z-0'" :aria-hidden="(current !== {{ $index }}).toString()" :inert="current !== {{ $index }} ? true : null" class="absolute inset-0 grid items-start transition-opacity duration-700 ease-in-out lg:grid-cols-[1fr_.9fr] lg:items-center">
                <div class="relative z-10 px-7 pt-10 sm:px-12 sm:pt-12 lg:px-16 lg:pt-0">
                    <p class="hero-eyebrow">{{ request()->routeIs('home') ? __('ĂN UỐNG CÓ HIỂU BIẾT') : __('DINH DƯỠNG VIỆT • ĂN UỐNG CÓ HIỂU BIẾT') }}</p>
                    <h1 class="mt-5 max-w-xl text-4xl font-black leading-[1.08] tracking-tight text-[#3d2b1f] sm:text-5xl xl:text-6xl">{{ $title }}</h1>
                    <p class="mt-5 max-w-lg text-base leading-relaxed text-[#694a33] sm:text-lg">{{ $description }}</p>
                    <a href="{{ $url }}" class="hero-action mt-7 inline-flex items-center justify-center px-6 py-3 font-bold">{{ $action }} <span aria-hidden="true" class="ml-3">→</span></a>
                </div>
                <div class="hero-photo-wrap absolute bottom-0 right-0 h-[36%] w-full sm:h-[40%] lg:inset-y-0 lg:right-0 lg:h-full lg:w-[48%]">
                    <img src="{{ $image }}" alt="{{ $title }}" class="h-full w-full object-cover" width="820" height="620" @if($index > 0) loading="lazy" @endif>
                </div>
            </article>
        @endforeach
    </div>
    <div class="absolute bottom-5 right-3 z-20 flex items-center rounded-full bg-white/90 p-2 shadow-lg backdrop-blur-sm lg:bottom-auto lg:right-5 lg:top-5">
        <button type="button" @click="prev()" aria-label="{{ __('Slide trước') }}" class="hero-control">‹</button>
        @foreach($slides as $index => $slide)<button type="button" @click="goTo({{ $index }})" :aria-pressed="(current === {{ $index }}).toString()" class="grid h-11 w-11 place-items-center rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#f26727]" aria-label="{{ __('Chuyển đến slide') }} {{ $index + 1 }}"><span :class="current === {{ $index }} ? 'w-7 bg-[#f26727]' : 'w-2 bg-[#c9b8a3]'" class="h-2 rounded-full transition-all duration-300"></span></button>@endforeach
        <button type="button" @click="next()" aria-label="{{ __('Slide tiếp theo') }}" class="hero-control">›</button>
    </div>
</section>
