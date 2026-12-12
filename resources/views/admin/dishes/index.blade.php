<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-black">Quản lý món ăn</h1></x-slot>

    <form method="GET" action="{{ route('admin.dishes.index') }}" class="card mb-5">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div><label class="label" for="dish-search">Tên món</label><input id="dish-search" name="q" class="input" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm món"></div>
            <div><label class="label" for="dish-feature">Đặc tính dinh dưỡng</label><select id="dish-feature" name="feature" class="input"><option value="">Tất cả</option><option value="vegetarian" @selected(($filters['feature'] ?? '') === 'vegetarian')>Món chay</option><option value="low_calorie" @selected(($filters['feature'] ?? '') === 'low_calorie')>Ít calo</option><option value="low_sodium" @selected(($filters['feature'] ?? '') === 'low_sodium')>Ít natri</option><option value="high_protein" @selected(($filters['feature'] ?? '') === 'high_protein')>Giàu đạm</option></select></div>
            <div><label class="label" for="dish-restaurant">Quán bán món</label><select id="dish-restaurant" name="restaurant" class="input"><option value="">Tất cả</option><option value="yes" @selected(($filters['restaurant'] ?? '') === 'yes')>Có quán</option><option value="no" @selected(($filters['restaurant'] ?? '') === 'no')>Chưa có quán</option></select></div>
            <div><label class="label" for="dish-min-calories">Kcal từ</label><input id="dish-min-calories" name="min_calories" type="number" min="0" step="0.1" class="input" value="{{ $filters['min_calories'] ?? '' }}"></div>
            <div><label class="label" for="dish-max-calories">Kcal đến</label><input id="dish-max-calories" name="max_calories" type="number" min="0" step="0.1" class="input" value="{{ $filters['max_calories'] ?? '' }}"></div>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-3"><button class="btn">Lọc</button><a class="btn-secondary" href="{{ route('admin.dishes.index') }}">Xóa lọc</a><span class="text-sm text-zinc-600 dark:text-zinc-300">{{ number_format($dishes->total()) }} kết quả</span><a class="btn ml-auto" href="{{ route('admin.dishes.create') }}">+ Thêm món</a></div>
    </form>

    <div class="table-wrap" tabindex="0" role="region" aria-label="{{ __('Danh mục') }}">
        <table class="table"><thead><tr><th>Món</th><th>Kcal / khẩu phần</th><th>Nguyên liệu</th><th>Quán</th><th></th></tr></thead><tbody>
            @forelse($dishes as $dish)
                <tr><td>{{ $dish->name }}</td><td>{{ $dish->calories }}</td><td>{{ $dish->ingredients_count }}</td><td>{{ $dish->restaurants_count }}</td><td><a class="action-edit" href="{{ route('admin.dishes.edit', $dish) }}">Sửa</a> <form class="inline" method="POST" action="{{ route('admin.dishes.destroy', $dish) }}">@csrf @method('DELETE')<button class="action-delete">Xóa</button></form></td></tr>
            @empty
                <tr><td colspan="5">Không có món phù hợp.</td></tr>
            @endforelse
        </tbody></table>
    </div>
    <div class="mt-4">{{ $dishes->links() }}</div>
</x-app-layout>
