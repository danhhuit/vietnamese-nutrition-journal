
<x-app-layout>
    <x-slot name="header"><h1>{{ __('Báo cáo & thống kê') }}</h1></x-slot>

    <form class="card form-toolbar mb-6">
        <div>
            <label class="label" for="report-start">{{ __('Từ ngày') }}</label>
            <input id="report-start" name="start" type="date" class="input" value="{{ $start->format('Y-m-d') }}">
        </div>
        <div>
            <label class="label" for="report-end">{{ __('Đến ngày') }}</label>
            <input id="report-end" name="end" type="date" class="input" value="{{ $end->format('Y-m-d') }}">
        </div>
        <button class="btn">{{ __('Xem') }}</button>
        <a class="btn-secondary" download href="{{ route('reports.pdf',['start'=>$start->format('Y-m-d'),'end'=>$end->format('Y-m-d')]) }}">{{ __('Xuất PDF') }}</a>
    </form>

    @if($demoEntries > 0)
        <p class="card mb-5 border border-amber-300 bg-amber-50 text-amber-950 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-100">{{ __('Báo cáo này có :count lần ghi món mô phỏng; chỉ dùng để trình diễn.', ['count' => number_format($demoEntries)]) }}</p>
    @endif

    <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="card metric-card"><dt class="metric-label">{{ __('Số ngày đạt mục tiêu') }}</dt><dd class="metric-value">{{ $daysOnTarget }}</dd></div>
        <div class="card metric-card"><dt class="metric-label">{{ __('Calo trung bình') }}</dt><dd class="metric-value">{{ round($daily->avg('calories') ?: 0) }} <span class="text-base">Kcal</span></dd></div>
        <div class="card metric-card"><dt class="metric-label">{{ __('Món ăn nhiều') }}</dt><dd class="font-bold wrap-anywhere">{{ $topDishes->join(', ') ?: __('Chưa có dữ liệu') }}</dd></div>
        <div class="card metric-card"><dt class="metric-label">{{ __('Quán đã ăn nhiều') }}</dt><dd class="font-bold wrap-anywhere">{{ $topRestaurants->join(', ') ?: __('Chưa có dữ liệu') }}</dd></div>
    </dl>

    <div class="mt-6 grid gap-5 lg:grid-cols-3">
        <section class="card min-w-0">
            <h2 class="panel-title mb-3" id="report-calorie">{{ __('Calo so với hạn mức') }}</h2>
            <div class="chart-area"><canvas id="calorieChart" role="img" aria-labelledby="report-calorie"></canvas></div>
        </section>
        <section class="card min-w-0">
            <h2 class="panel-title mb-3" id="report-macro">{{ __('Tỉ lệ Protein – Fat – Carb') }}</h2>
            <div class="chart-area"><canvas id="macroChart" role="img" aria-labelledby="report-macro"></canvas></div>
        </section>
        <section class="card min-w-0">
            <h2 class="panel-title mb-3" id="report-weight">{{ __('Biểu đồ cân nặng') }}</h2>
            <div class="chart-area"><canvas id="weightChart" role="img" aria-labelledby="report-weight"></canvas></div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.documentElement;
            const theme = (token) => getComputedStyle(root).getPropertyValue(token).trim();
            const options = {
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: () => theme('--ui-title') } } },
            };
            const axes = () => ({
                x: { ticks: { color: () => theme('--ui-muted'), maxTicksLimit: 7 }, grid: { color: () => theme('--ui-edge') } },
                y: { ticks: { color: () => theme('--ui-muted') }, grid: { color: () => theme('--ui-edge') } },
            });
            const charts = [
                new Chart(document.getElementById('calorieChart'), {
                    type: 'bar',
                    data: {
                        labels: @js($daily->pluck('date')),
                        datasets: [
                            { label: @js(__('Kcal nạp')), data: @js($daily->pluck('calories')), backgroundColor: '#16835e', borderRadius: 4 },
                            { label: @js(__('Hạn mức')), data: @js($daily->map(fn()=>round($target))), type: 'line', borderColor: () => theme('--ui-action'), order: -1 },
                        ],
                    },
                    options: { ...options, scales: axes() },
                }),
                new Chart(document.getElementById('macroChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Protein', 'Fat', 'Carb'],
                        datasets: [{
                            data: @js(array_values($macroTotals)),
                            backgroundColor: ['#16835e', '#c46527', '#3b82be'],
                            borderColor: () => theme('--ui-surface'),
                        }],
                    },
                    options,
                }),
                new Chart(document.getElementById('weightChart'), {
                    type: 'line',
                    data: {
                        labels: @js($weights->pluck('recorded_on')->map->format('d/m')),
                        datasets: [{ label: @js(__('Cân nặng (kg)')), data: @js($weights->pluck('weight_kg')), borderColor: () => theme('--ui-nutrition') }],
                    },
                    options: { ...options, scales: axes() },
                }),
            ];
            new MutationObserver(() => charts.forEach(chart => chart.update('none')))
                .observe(root, { attributes: true, attributeFilter: ['class'] });
        });
    </script>
</x-app-layout>
