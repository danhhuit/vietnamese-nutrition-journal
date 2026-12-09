<x-app-layout>
    <x-slot name="header">
        <h1>{{ __('Xin chào, :name', ['name' => auth()->user()->name]) }}</h1>
        <p>{{ __('Tổng quan dinh dưỡng hôm nay') }}</p>
    </x-slot>
    <section data-sync-region="dashboard">
        @unless($profile)
            <div class="mb-6 rounded-2xl border border-amber-300 bg-amber-50 p-5 text-amber-900 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-100">
                Hãy <a class="font-bold underline" href="{{ route('health-profile.edit') }}">thiết lập hồ sơ thể trạng</a> để nhận hạn mức cá nhân hóa.
            </div>
        @endunless

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-5">
            <div class="card metric-card col-span-2 sm:col-span-3 lg:col-span-2">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="metric-label">{{ __('Năng lượng hôm nay') }}</p>
                        <p class="metric-value mt-2">{{ round($totals['calories']) }} <span class="text-base">/ {{ round($target) }} Kcal</span></p>
                    </div>
                    <span class="badge">{{ min(100,round($totals['calories']/$target*100)) }}%</span>
                </div>
                <div class="nutrition-track mt-3 h-2.5"><div class="h-full rounded-full bg-emerald-600 dark:bg-emerald-400" style="width:{{ min(100,$totals['calories']/$target*100) }}%"></div></div>
            </div>
            @foreach(['protein_g'=>__('Protein'),'fat_g'=>__('Chất béo'),'carb_g'=>__('Tinh bột')] as $key=>$label)
                <div class="card metric-card">
                    <p class="metric-label">{{ $label }}</p>
                    <p class="metric-value">{{ $totals[$key] }} <span class="text-base">g</span></p>
                </div>
            @endforeach
        </div>
        @foreach($warnings as $warning)
            <div class="mt-4 rounded-xl p-4 {{ $warning['level']==='danger'?'bg-red-100 text-red-900 dark:bg-red-950 dark:text-red-100':($warning['level']==='warning'?'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-100':'bg-blue-100 text-blue-900 dark:bg-blue-950 dark:text-blue-100') }}">{{ $warning['message'] }}</div>
        @endforeach
        <div class="mt-5 flex flex-wrap gap-3">
            <a class="btn" href="{{ route('journal.index') }}">{{ __('Ghi bữa ăn') }}</a>
            <a class="btn-secondary" href="{{ route('suggestions') }}">{{ __('Gợi ý bữa kế tiếp') }}</a>
            <a class="btn-secondary" href="{{ route('reports.index') }}">{{ __('Xem báo cáo') }}</a>
        </div>
        <section class="mt-9">
            <h2 class="panel-title mb-4">{{ __('Gợi ý phù hợp hôm nay') }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($recommendations as $dish)
                    <article class="catalog-card catalog-card-with-actions">
                        <a href="{{ route('dishes.show',$dish) }}" class="catalog-card-link">
                        <x-catalog-image :item="$dish" />
                        <div class="p-5">
                            <h3 class="panel-title">{{ $dish->name }}</h3>
                            <p class="nutrition-value mt-2">{{ round($dish->calories) }} Kcal • {{ $dish->protein_g }}g đạm</p>
                            <p class="text-muted mt-1 text-sm">{{ __(':count quán có bán', ['count' => $dish->restaurants->count()]) }}</p>
                        </div>
                        </a>
                        <x-catalog-actions :item="$dish" />
                    </article>
                @empty
                    <p class="empty-state">Hãy bổ sung dữ liệu hoặc điều chỉnh bộ lọc.</p>
                @endforelse
            </div>
        </section>
    </section>
    <div class="mt-10">@include('home.slider')</div>
</x-app-layout>
