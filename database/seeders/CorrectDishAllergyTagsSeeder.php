<?php

namespace Database\Seeders;

use App\Models\AllergyTag;
use App\Models\Dish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class CorrectDishAllergyTagsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $allergy = AllergyTag::updateOrCreate(
                ['slug' => 'hai-san'],
                ['name' => 'Cá và hải sản']
            );

            $dishNames = [
                'Cá kho tộ',
                'Canh chua cá',
                'Bún mắm',
                'Bún đậu mắm tôm',
                'Gỏi cuốn tôm thịt',
                'Bánh canh cua',
                'Bún riêu',
                'Bánh xèo',
            ];

            $dishes = Dish::query()
                ->whereIn('name', $dishNames)
                ->orWhereHas('ingredients', function ($query) {
                    $query->where(function ($ingredients) {
                        $ingredients
                            ->whereIn('foods.name', [
                                'Cá lóc',
                                'Tôm sú',
                                'Cua biển',
                                'Nước mắm',
                                'Mắm tôm',
                            ])
                            ->orWhereHas('foodGroup', function ($group) {
                                $group->where('slug', 'thuy-san');
                            });
                    });
                })
                ->get();

            foreach ($dishes as $dish) {
                $dish->allergies()->syncWithoutDetaching([
                    $allergy->id,
                ]);
            }

            $this->command?->info(
                'Đã cập nhật nhãn dị ứng cho '
                    . $dishes->count()
                    . ' món ăn.'
            );
        });
    }
}
