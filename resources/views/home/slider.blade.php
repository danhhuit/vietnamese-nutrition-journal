@php($slides = [
[
__('Tra cứu giá trị dinh dưỡng'),
__('Xem năng lượng và các thành phần trong 100g thực phẩm.'),
route('foods.index'),
__('Khám phá thực phẩm'),
asset('images/slides/pho-bo.jpg')
],
[
__('Món Việt mỗi ngày'),
__('So sánh khẩu phần và chọn món phù hợp với mục tiêu.'),
route('dishes.index'),
__('Xem món ăn'),
asset('images/slides/banh-xeo.jpg')
],
[
__('Tìm quán ăn'),
__('Đối chiếu địa chỉ, thực đơn và vị trí trước khi đến.'),
route('restaurants.index'),
__('Xem quán ăn'),
asset('images/slides/quan-an-duong-pho.jpg')
],
[
__('Ghi nhật ký ăn uống'),
__('Theo dõi bữa sáng, trưa, tối và bữa phụ trong một nơi.'),
auth()->check() ? route('journal.index') : route('register'),
__('Bắt đầu ghi chép'),
asset('images/slides/bun-thit-nuong.jpg')
],
[
__('Hiểu nhu cầu của bạn'),
__('Tính BMI, BMR và mức năng lượng tham khảo.'),
route('calculator'),
__('Mở công cụ'),
asset('images/slides/banh-mi.jpg')
],
])


<section
    x-data="{
        current: 0,
        total: {{ count($slides) }},
        timer: null,

        next() {
            this.current = (this.current + 1) % this.total;
        },

        prev() {
            this.current = (this.current - 1 + this.total) % this.total;
        },

        goTo(index) {
            this.current = index;
        },

        start() {
            this.stop();
            this.timer = setInterval(() => this.next(), 5000);
        },

        stop() {
            if (this.timer !== null) {
                clearInterval(this.timer);
                this.timer = null;
            }
        }
    }"
    x-init="start()"
    @mouseenter="stop()"
    @mouseleave="start()"
    @keydown.left.prevent="prev()"
    @keydown.right.prevent="next()"
    class="group relative h-[22rem] overflow-hidden rounded-3xl border-2 border-[#2A8627] bg-transparent sm:h-[27rem] lg:h-[30rem]"
    aria-label="{{ __('Giới thiệu tính năng') }}">

    @foreach($slides as $index => [$title, $description, $url, $action, $image])

    <div
        x-cloak
        :class="current === {{ $index }}
                ? 'opacity-100 z-10'
                : 'opacity-0 pointer-events-none z-0'"
        :aria-hidden="(current !== {{ $index }}).toString()"
        :inert="current !== {{ $index }} ? true : null"
        class="absolute inset-0 transition-opacity duration-700 ease-in-out">

        <img
            src="{{ $image }}"
            alt="{{ $title }}"
            class="absolute inset-0 h-full w-full object-cover object-center">

        <div
            class="absolute inset-0 flex items-center bg-gradient-to-r from-black/85 via-black/50 to-transparent px-12 opacity-0 transition-opacity duration-500 group-hover:opacity-100 focus-within:opacity-100 [@media(hover:none)]:opacity-100 sm:px-20">

            <div class="max-w-2xl">

                <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                    {{ $title }}
                </h2>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">
                    {{ $description }}
                </p>

                <a
                    href="{{ $url }}"
                    class="mt-7 inline-flex rounded-lg bg-[#2A8627] px-6 py-3 font-semibold text-white transition hover:bg-[#226e20] hover:no-underline">
                    {{ $action }}
                </a>

            </div>

        </div>

    </div>

    @endforeach

    <button
        type="button"
        @click="prev()"
        aria-label="Slide trước"
        class="absolute left-3 top-1/2 z-30 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-[#2A8627]/90 text-white shadow-lg transition hover:scale-110 hover:bg-[#2A8627] sm:h-12 sm:w-12">
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-6 w-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <button
        type="button"
        @click="next()"
        aria-label="Slide tiếp theo"
        class="absolute right-3 top-1/2 z-30 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-[#2A8627]/90 text-white shadow-lg transition hover:scale-110 hover:bg-[#2A8627] sm:h-12 sm:w-12">
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-6 w-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <div class="absolute bottom-5 left-0 right-0 z-30 flex items-center justify-center gap-3">

        @foreach($slides as $index => $slide)

        <button
            type="button"
            @click="goTo({{ $index }})"
            :class="current === {{ $index }}
                    ? 'w-9 bg-[#2A8627]'
                    : 'w-5 bg-white/70'"
            :aria-pressed="(current === {{ $index }}).toString()"
            class="h-2 rounded-full shadow-md transition-all duration-300"
            aria-label="Chuyển đến slide {{ $index + 1 }}"></button>

        @endforeach

    </div>

</section>