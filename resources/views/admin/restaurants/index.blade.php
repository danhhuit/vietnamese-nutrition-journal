<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-black">Quản lý quán ăn</h1></x-slot>

    <div class="card mb-5">
        <form method="GET" action="{{ route('admin.restaurants.index') }}">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div><label class="label" for="restaurant-search">Tên quán</label><input id="restaurant-search" name="q" class="input" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm quán"></div>
                <div><label class="label" for="restaurant-area">Khu vực</label><select id="restaurant-area" name="area" class="input"><option value="">Tất cả khu vực</option>@foreach($areas as $area)<option value="{{ $area }}" @selected(($filters['area'] ?? '') === $area)>{{ $area }}</option>@endforeach</select></div>
                <div><label class="label" for="restaurant-price">Mức giá</label><select id="restaurant-price" name="price_level" class="input"><option value="">Tất cả mức giá</option><option value="budget" @selected(($filters['price_level'] ?? '') === 'budget')>Bình dân</option><option value="medium" @selected(($filters['price_level'] ?? '') === 'medium')>Trung bình</option><option value="premium" @selected(($filters['price_level'] ?? '') === 'premium')>Cao cấp</option></select></div>
                <div><label class="label" for="restaurant-menu">Thực đơn</label><select id="restaurant-menu" name="menu" class="input"><option value="">Tất cả</option><option value="yes" @selected(($filters['menu'] ?? '') === 'yes')>Có món</option><option value="no" @selected(($filters['menu'] ?? '') === 'no')>Chưa có món</option></select></div>
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-3"><button class="btn">Lọc</button><a class="btn-secondary" href="{{ route('admin.restaurants.index') }}">Xóa lọc</a><span class="text-sm text-zinc-600 dark:text-zinc-300">{{ number_format($restaurants->total()) }} kết quả</span><a class="btn ml-auto" href="{{ route('admin.restaurants.create') }}">+ Thêm quán</a></div>
        </form>
    </div>

    <div class="table-wrap" tabindex="0" role="region" aria-label="{{ __('Danh mục') }}">
        <table class="table"><thead><tr><th>Quán</th><th>Khu vực</th><th>Mức giá</th><th>Số món</th><th></th></tr></thead><tbody>
            @forelse($restaurants as $restaurant)
                <tr><td>{{ $restaurant->name }}</td><td>{{ $restaurant->area }}</td><td>{{ match($restaurant->price_level) { 'budget' => 'Bình dân', 'premium' => 'Cao cấp', default => 'Trung bình' } }}</td><td>{{ $restaurant->dishes_count }}</td><td><a class="action-edit" href="{{ route('admin.restaurants.edit', $restaurant) }}">Sửa</a> <form class="inline" method="POST" action="{{ route('admin.restaurants.destroy', $restaurant) }}">@csrf @method('DELETE')<button class="action-delete">Xóa</button></form></td></tr>
            @empty
                <tr><td colspan="5">Không có quán phù hợp.</td></tr>
            @endforelse
        </tbody></table>
    </div>
    <div class="mt-4">{{ $restaurants->links() }}</div>
</x-app-layout>
