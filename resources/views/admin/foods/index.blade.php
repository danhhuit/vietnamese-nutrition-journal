<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-black">Quản lý thực phẩm</h1></x-slot>

    <form method="GET" action="{{ route('admin.foods.index') }}" class="card mb-5">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div><label class="label" for="food-search">Tên thực phẩm</label><input id="food-search" name="q" class="input" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm thực phẩm"></div>
            <div><label class="label" for="food-group">Nhóm</label><select id="food-group" name="food_group_id" class="input"><option value="">Tất cả nhóm</option>@foreach($groups as $group)<option value="{{ $group->id }}" @selected(($filters['food_group_id'] ?? '') == $group->id)>{{ $group->name_vi }}</option>@endforeach</select></div>
            <div><label class="label" for="food-origin">Nguồn gốc</label><select id="food-origin" name="origin" class="input"><option value="">Tất cả</option><option value="plant" @selected(($filters['origin'] ?? '') === 'plant')>Thực vật</option><option value="animal" @selected(($filters['origin'] ?? '') === 'animal')>Động vật</option><option value="mixed" @selected(($filters['origin'] ?? '') === 'mixed')>Hỗn hợp</option></select></div>
            <div><label class="label" for="food-min-calories">Kcal từ</label><input id="food-min-calories" name="min_calories" type="number" min="0" step="0.1" class="input" value="{{ $filters['min_calories'] ?? '' }}"></div>
            <div><label class="label" for="food-max-calories">Kcal đến</label><input id="food-max-calories" name="max_calories" type="number" min="0" step="0.1" class="input" value="{{ $filters['max_calories'] ?? '' }}"></div>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-3"><button class="btn">Lọc</button><a class="btn-secondary" href="{{ route('admin.foods.index') }}">Xóa lọc</a><span class="text-sm text-zinc-600 dark:text-zinc-300">{{ number_format($foods->total()) }} kết quả</span><a class="btn ml-auto" href="{{ route('admin.foods.create') }}">+ Thêm thực phẩm</a></div>
    </form>

    <div class="table-wrap" tabindex="0" role="region" aria-label="{{ __('Danh mục') }}">
        <table class="table"><thead><tr><th>Tên</th><th>Nhóm</th><th>Nguồn gốc</th><th>Kcal / 100 g</th><th></th></tr></thead><tbody>
            @forelse($foods as $food)
                <tr><td>{{ $food->name }}</td><td>{{ $food->foodGroup->name_vi }}</td><td>{{ match($food->origin) { 'animal' => 'Động vật', 'mixed' => 'Hỗn hợp', default => 'Thực vật' } }}</td><td>{{ $food->calories }}</td><td class="flex gap-2"><a href="{{ route('admin.foods.edit', $food) }}" class="action-edit">Sửa</a><form method="POST" action="{{ route('admin.foods.destroy', $food) }}">@csrf @method('DELETE')<button class="action-delete">Xóa</button></form></td></tr>
            @empty
                <tr><td colspan="5">Không có thực phẩm phù hợp.</td></tr>
            @endforelse
        </tbody></table>
    </div>
    <div class="mt-4">{{ $foods->links() }}</div>
</x-app-layout>
