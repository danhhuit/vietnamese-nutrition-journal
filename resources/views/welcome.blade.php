<x-app-layout>
    @include('home.slider')
    <form action="{{ route('search') }}" class="home-search relative z-20 mx-auto -mt-1 max-w-5xl p-5 sm:-mt-12 sm:p-7">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><div><p class="eyebrow">{{ __('BẮT ĐẦU TỪ ĐÂY') }}</p><label for="q" class="mt-1 block text-xl font-extrabold text-[#3d2b1f] dark:text-white">{{ __('Hôm nay bạn muốn ăn gì?') }}</label></div><span class="hidden text-sm text-[#7a6858] dark:text-zinc-300 sm:block">{{ __('Tìm món ăn, thực phẩm hoặc quán ăn') }}</span></div>
        <div class="flex flex-col gap-3 sm:flex-row"><input id="q" name="q" class="input min-w-0 flex-1" placeholder="{{ __('Ví dụ: phở bò, bánh mì, cơm tấm...') }}"><button class="btn min-w-32">{{ __('Tìm kiếm') }}</button></div>
    </form>
    <section class="mt-14" aria-labelledby="explore-heading">
        <div class="section-heading"><div><p class="eyebrow">{{ __('KHÁM PHÁ THEO NHU CẦU') }}</p><h2 id="explore-heading">{{ __('Mọi thứ cho một bữa ăn tốt hơn') }}</h2></div></div>
        <div class="grid gap-5 md:grid-cols-3">
            <a href="{{ route('foods.index') }}" class="discovery-card"><span class="discovery-number">01</span><h3>{{ __('Tra cứu dinh dưỡng') }}</h3><p>{{ __('Năng lượng, dưỡng chất và nguồn dữ liệu rõ ràng trên mỗi 100g.') }}</p><span class="discovery-link">{{ __('Xem thực phẩm') }} →</span></a>
            <a href="{{ route('dishes.index') }}" class="discovery-card"><span class="discovery-number">02</span><h3>{{ __('Chọn món Việt') }}</h3><p>{{ __('Đối chiếu khẩu phần và tìm món hợp với mục tiêu ăn uống.') }}</p><span class="discovery-link">{{ __('Xem món ăn') }} →</span></a>
            <a href="{{ route('restaurants.index') }}" class="discovery-card"><span class="discovery-number">03</span><h3>{{ __('Tìm quán phù hợp') }}</h3><p>{{ __('Khám phá quán ăn địa phương và kiểm tra thực đơn trước khi đến.') }}</p><span class="discovery-link">{{ __('Xem quán ăn') }} →</span></a>
        </div>
    </section>
    @include('home.featured-carousels')
    <section class="home-cta mt-16 rounded-[2rem] px-7 py-10 sm:px-12 sm:py-12"><div class="max-w-2xl"><p class="eyebrow !text-orange-200">{{ __('BẮT ĐẦU HÀNH TRÌNH CỦA BẠN') }}</p><h2 class="mt-3 text-3xl font-black leading-tight text-white sm:text-4xl">{{ __('Ăn ngon vẫn có thể ăn đúng.') }}</h2><p class="mt-3 text-white/85">{{ __('Ghi nhanh bữa ăn, theo dõi tiến độ và xem báo cáo của riêng bạn.') }}</p><a href="{{ auth()->check() ? route('journal.index') : route('register') }}" class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 font-bold text-[#3d2b1f] hover:bg-orange-50 hover:no-underline">{{ __('Bắt đầu ngay') }} →</a></div></section>
</x-app-layout>
