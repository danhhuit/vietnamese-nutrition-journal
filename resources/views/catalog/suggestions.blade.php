<x-app-layout><x-slot name="header"><h1 class="text-2xl font-black">{{ __('Gợi ý bữa kế tiếp') }}</h1><p>Bạn còn khoảng {{ round($remaining) }} Kcal hôm nay</p></x-slot><form class="card form-toolbar mb-6"><select aria-label="{{ __('Mục tiêu') }}" name="goal" class="input max-w-sm"><option value="">{{ __('Theo hồ sơ cá nhân') }}</option><option value="lose">{{ __('Ít calo') }}</option><option value="low_sodium">{{ __('Ít muối') }}</option><option value="gain">{{ __('Giàu đạm') }}</option><option value="vegetarian">{{ __('Món chay') }}</option></select><button class="btn">{{ __('Áp dụng') }}</button></form><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse($dishes as $dish)<article class="catalog-card catalog-card-with-actions">
    <a class="catalog-card-link" href="{{ route('dishes.show',$dish) }}">
    <x-catalog-image :item="$dish" />
    <div class="p-5">
        <h2 class="panel-title">{{ __($dish->name) }}</h2>
        <p class="nutrition-value mt-2">{{ round($dish->calories) }} Kcal • {{ $dish->protein_g }}g đạm</p><p class="text-muted text-sm">{{ $dish->restaurants->pluck('name')->join(', ') ?: 'Chưa có quán' }}</p>
    </div>
    </a>
    <x-catalog-actions :item="$dish" />
</article>@empty<div class="empty-state">{{ __('Không có món phù hợp. Hãy điều chỉnh mục tiêu hoặc calo còn lại.') }}</div>@endforelse</div></x-app-layout>
