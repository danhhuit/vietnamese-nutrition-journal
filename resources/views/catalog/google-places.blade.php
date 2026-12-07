<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold">Tìm quán phù hợp quanh bạn</h1>
        <p class="mt-1 text-sm">Bạn chủ động cấp vị trí; tọa độ chỉ dùng cho lần tìm kiếm hiện tại và không được lưu vào cơ sở dữ liệu.</p>
    </x-slot>

    <section x-data="{
        locating: false,
        locationError: '',
        locate() {
            if (!navigator.geolocation) { this.locationError = 'Trình duyệt không hỗ trợ định vị.'; return; }
            this.locating = true; this.locationError = '';
            navigator.geolocation.getCurrentPosition(
                position => {
                    this.$refs.latitude.value = position.coords.latitude;
                    this.$refs.longitude.value = position.coords.longitude;
                    this.$refs.locationForm.submit();
                },
                error => {
                    this.locating = false;
                    this.locationError = error.code === 1 ? 'Bạn chưa cho phép truy cập vị trí.' : 'Không thể xác định vị trí. Hãy bật định vị và thử lại.';
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 300000 }
            );
        }
    }" class="card mb-6">
        <form x-ref="locationForm" method="GET" action="{{ route('restaurants.google') }}" class="grid items-end gap-4 md:grid-cols-3">
            <input x-ref="latitude" type="hidden" name="latitude" value="{{ $latitude }}">
            <input x-ref="longitude" type="hidden" name="longitude" value="{{ $longitude }}">
            @if($dish !== '')<input type="hidden" name="dish" value="{{ $dish }}">@endif
            <div><label class="label" for="nearby-preference">Nhu cầu của bạn</label><select id="nearby-preference" name="preference" class="input"><option value="vietnamese" @selected($preference === 'vietnamese')>Món Việt</option><option value="healthy" @selected($preference === 'healthy')>Ăn lành mạnh / giảm cân</option><option value="vegetarian" @selected($preference === 'vegetarian')>Món chay</option><option value="seafood" @selected($preference === 'seafood')>Hải sản</option><option value="all" @selected($preference === 'all')>Tất cả nhà hàng</option></select></div>
            <div><label class="label" for="nearby-radius">Bán kính tìm kiếm</label><select id="nearby-radius" name="radius" class="input">@foreach([500=>'500 m',1000=>'1 km',1500=>'1,5 km',2000=>'2 km',5000=>'5 km',10000=>'10 km'] as $value=>$label)<option value="{{ $value }}" @selected($radius === $value)>{{ $label }}</option>@endforeach</select></div>
            <button type="button" class="btn min-h-11" @click="locate()" :disabled="locating"><span x-show="!locating">Dùng vị trí hiện tại</span><span x-show="locating" x-cloak>Đang xác định vị trí...</span></button>
        </form>
        <div x-show="locating" x-cloak class="mt-5 grid animate-pulse gap-3 md:grid-cols-2" role="status" aria-label="Đang tìm quán"><div class="h-28 rounded-xl bg-emerald-100 dark:bg-zinc-700"></div><div class="h-28 rounded-xl bg-emerald-100 dark:bg-zinc-700"></div></div>
        <p x-show="locationError" x-cloak class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-100" x-text="locationError" role="alert"></p>
        @if($hasLocation)<p class="mt-3 text-sm text-emerald-800 dark:text-emerald-200">Đã nhận vị trí. Kết quả được xếp từ gần đến xa trong bán kính {{ number_format($radius / 1000, 1, ',', '.') }} km.</p>@endif
        @if($dish !== '')<p class="mt-2 text-sm text-zinc-700 dark:text-zinc-200">Đang ưu tiên tên quán có “<strong>{{ $dish }}</strong>”. Hãy kiểm tra thực đơn trước khi đến vì dữ liệu địa điểm không xác nhận món đang bán.</p>@endif
    </section>

    @unless($configured)
        <div class="card border-amber-300 bg-amber-50 text-amber-950 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-100">Quản trị viên cần đặt <code>GEOAPIFY_API_KEY</code> (khuyên dùng) hoặc <code>GOOGLE_PLACES_API_KEY</code> trong <code>.env</code> để bật tìm kiếm trực tiếp.</div>
    @endunless

    @if($error)<div class="card border-red-300 bg-red-50 text-red-900 dark:border-red-800 dark:bg-red-950 dark:text-red-100" role="alert">{{ $error }}</div>@endif

    @if($configured && !$hasLocation && !$error)
        <div class="card text-center"><h2 class="text-xl font-bold">Cần vị trí của bạn</h2><p class="mt-2 text-zinc-600 dark:text-zinc-300">Chọn nhu cầu, bán kính rồi bấm “Dùng vị trí hiện tại”. Trình duyệt sẽ hỏi quyền trước khi gửi tọa độ.</p></div>
    @endif

    @if($configured && $hasLocation && (!$error || count($places)))
        <div class="mb-4 flex items-center justify-between gap-3">
            <p class="font-semibold">{{ count($places) }} quán phù hợp gần bạn</p>
            @if($provider === 'geoapify')
                <span class="text-sm text-zinc-500">Powered by <a href="https://www.geoapify.com/" target="_blank" rel="noopener noreferrer">Geoapify</a> · © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a></span>
            @elseif($provider === 'google')
                <span class="text-sm text-zinc-500">Powered by Google</span>
            @else
                <span class="text-sm text-zinc-500">Danh sách tham khảo trong ứng dụng</span>
            @endif
        </div>
        <div class="grid gap-5 md:grid-cols-2">
            @forelse($places as $place)
                <article class="card flex flex-col">
                    <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-300">{{ $place['type'] ?: 'Nhà hàng' }}</p><h2 class="mt-1 text-lg font-bold">{{ $place['name'] }}</h2></div>@if($place['distance_m'] !== null)<span class="badge whitespace-nowrap">{{ $place['distance_m'] < 1000 ? $place['distance_m'].' m' : number_format($place['distance_m']/1000, 1, ',', '.').' km' }}</span>@endif</div>
                    <p class="mt-3 text-sm">{{ $place['address'] }}</p>
                    <div class="mt-3 flex flex-wrap gap-2 text-sm">
                        @if($place['rating'] !== null)<span class="badge">{{ number_format($place['rating'], 1) }}/5 · {{ number_format($place['rating_count'] ?? 0) }} đánh giá</span>@endif
                        @if($place['open_now'] === true)<span class="badge border-emerald-300 bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-100">Đang mở cửa</span>@elseif($place['open_now'] === false)<span class="badge border-red-200 bg-red-50 text-red-800 dark:border-red-800 dark:bg-red-950 dark:text-red-100">Đang đóng cửa</span>@endif
                        @if($place['price_level'])<span class="badge">Mức giá: {{ $place['price_level'] }}</span>@endif
                        @if($place['business_status'] && $place['business_status'] !== 'OPERATIONAL')<span class="badge border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-100">Trạng thái: {{ $place['business_status'] === 'CLOSED_TEMPORARILY' ? 'Tạm đóng cửa' : 'Đã đóng cửa' }}</span>@endif
                    </div>
                    @if($place['phone'])<p class="mt-3 text-sm"><strong>Điện thoại:</strong> {{ $place['phone'] }}</p>@endif
                    <div class="mt-auto flex flex-wrap gap-2 pt-5">
                        @if($place['maps_url'])<a class="btn-secondary" href="{{ $place['maps_url'] }}" target="_blank" rel="noopener noreferrer">Mở bản đồ</a>@endif
                        @if($place['website'])<a class="btn-secondary" href="{{ $place['website'] }}" target="_blank" rel="noopener noreferrer">Website</a>@endif
                    </div>
                </article>
            @empty
                <div class="card md:col-span-2 text-center"><h2 class="font-bold">Chưa tìm thấy quán phù hợp</h2><p class="mt-2 text-sm">Hãy tăng bán kính hoặc chọn “Tất cả nhà hàng”.</p></div>
            @endforelse
        </div>
    @endif

    <p class="mt-8 text-xs text-zinc-500">Kết quả tìm kiếm trực tiếp tối đa 20 quán mỗi lần. Dữ liệu địa điểm có thể chưa đầy đủ; thông tin dinh dưỡng thực tế cần kiểm tra trong thực đơn trước khi chọn món.</p>
</x-app-layout>
