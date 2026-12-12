<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\FoodGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class FoodController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'food_group_id' => ['nullable', 'integer', 'exists:food_groups,id'],
            'origin' => ['nullable', 'in:animal,plant,mixed'],
            'min_calories' => ['nullable', 'numeric', 'min:0'],
            'max_calories' => ['nullable', 'numeric', 'min:0', ...($request->filled('min_calories') ? ['gte:min_calories'] : [])],
        ]);

        $foods = Food::with('foodGroup')->search($filters['q'] ?? null)
            ->when(isset($filters['food_group_id']), fn ($query) => $query->where('food_group_id', $filters['food_group_id']))
            ->when(filled($filters['origin'] ?? null), fn ($query) => $query->where('origin', $filters['origin']))
            ->when(isset($filters['min_calories']), fn ($query) => $query->where('calories', '>=', $filters['min_calories']))
            ->when(isset($filters['max_calories']), fn ($query) => $query->where('calories', '<=', $filters['max_calories']))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.foods.index', [
            'foods' => $foods,
            'groups' => FoodGroup::orderBy('name_vi')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.foods.form', ['food' => new Food, 'groups' => FoodGroup::orderBy('name_vi')->get()]);
    }

    public function edit(Food $food): View
    {
        return view('admin.foods.form', ['food' => $food, 'groups' => FoodGroup::orderBy('name_vi')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Food::create($this->validated($request, new Food));

        return redirect()->route('admin.foods.index')->with('status', __('Đã thêm thực phẩm.'));
    }

    public function update(Request $request, Food $food): RedirectResponse
    {
        $food->update($this->validated($request, $food));

        return redirect()->route('admin.foods.index')->with('status', __('Đã cập nhật thực phẩm.'));
    }

    public function destroy(Food $food): RedirectResponse
    {
        abort_if($food->dishes()->exists(), 422, __('Thực phẩm đang được dùng trong món ăn.'));
        $food->delete();

        return back()->with('status', __('Đã xóa thực phẩm.'));
    }

    private function validated(Request $request, Food $food): array
    {
        $data = $request->validate(['food_group_id' => ['required', 'exists:food_groups,id'], 'name' => ['required', 'string', 'max:255', 'unique:foods,name,'.($food->id ?: 'NULL')], 'origin' => ['required', 'in:animal,plant,mixed'], 'source' => ['nullable', 'string', 'max:255'], 'calories' => ['required', 'numeric', 'min:0'], 'protein_g' => ['required', 'numeric', 'min:0'], 'fat_g' => ['required', 'numeric', 'min:0'], 'carb_g' => ['required', 'numeric', 'min:0'], 'fiber_g' => ['nullable', 'numeric', 'min:0'], 'calcium_mg' => ['nullable', 'numeric', 'min:0'], 'iron_mg' => ['nullable', 'numeric', 'min:0'], 'sodium_mg' => ['nullable', 'numeric', 'min:0'], 'potassium_mg' => ['nullable', 'numeric', 'min:0'], 'vitamin_a_mcg' => ['nullable', 'numeric', 'min:0'], 'vitamin_c_mg' => ['nullable', 'numeric', 'min:0']]);
        $data['normalized_name'] = Food::normalize($data['name']);

        return $data;
    }
}
