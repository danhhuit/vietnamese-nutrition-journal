<x-app-layout>
    @include('home.slider')
    <form action="{{ route('search') }}" class="home-search relative z-20 mx-auto mt-3 max-w-5xl p-5 sm:-mt-12 sm:p-7">
        <label for="q" class="mb-4 block text-xl font-extrabold text-[#3d2b1f] dark:text-white">{{ __('Tìm món ăn, thực phẩm hoặc quán ăn') }}</label>
        <div class="flex flex-col gap-3 sm:flex-row"><x-catalog-query id="q" :placeholder="__('Ví dụ: phở bò, bánh mì, cơm tấm...')" /><button class="btn min-w-32">{{ __('Tìm kiếm') }}</button></div>
    </form>
    <section class="mt-14" aria-labelledby="explore-heading">
        <div class="section-heading"><h2 id="explore-heading">{{ __('Tra cứu món Việt') }}</h2></div>
        <div class="grid gap-5 md:grid-cols-3">
            <a href="{{ route('foods.index') }}" class="discovery-card"><h3>{{ __('Tra cứu dinh dưỡng') }}</h3><p>{{ __('Năng lượng, dưỡng chất và nguồn dữ liệu rõ ràng trên mỗi 100g.') }}</p><span class="discovery-link">{{ __('Xem thực phẩm') }} <span aria-hidden="true">→</span></span></a>
            <a href="{{ route('dishes.index') }}" class="discovery-card"><h3>{{ __('Chọn món Việt') }}</h3><p>{{ __('Đối chiếu khẩu phần và tìm món hợp với mục tiêu ăn uống.') }}</p><span class="discovery-link">{{ __('Xem món ăn') }} <span aria-hidden="true">→</span></span></a>
            <a href="{{ route('restaurants.index') }}" class="discovery-card"><h3>{{ __('Tìm quán phù hợp') }}</h3><p>{{ __('Khám phá quán ăn địa phương và kiểm tra thực đơn trước khi đến.') }}</p><span class="discovery-link">{{ __('Xem quán ăn') }} <span aria-hidden="true">→</span></span></a>
        </div>
    </section>
    @include('home.featured-carousels')
    <section class="home-cta mt-16 rounded-[2rem] px-7 py-10 sm:px-12 sm:py-12"><div class="max-w-2xl"><p class="eyebrow !text-orange-200">{{ __('BẮT ĐẦU HÀNH TRÌNH CỦA BẠN') }}</p><h2 class="mt-3 text-3xl font-black leading-tight text-white sm:text-4xl">{{ __('Ăn ngon vẫn có thể ăn đúng.') }}</h2><p class="mt-3 text-white/85">{{ __('Ghi nhanh bữa ăn, theo dõi tiến độ và xem báo cáo của riêng bạn.') }}</p><a href="{{ auth()->check() ? route('journal.index') : route('register') }}" class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 font-bold text-[#3d2b1f] hover:bg-orange-50 hover:no-underline">{{ __('Bắt đầu ngay') }} →</a></div></section>
</x-app-layout>
