<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-bold">{{ __('Quản trị hệ thống') }}</h1></x-slot>

    @php
        $charts = [
            'Tài khoản và hồ sơ' => [
                'users' => 'Người dùng',
                'health_profiles' => 'Hồ sơ sức khỏe',
                'health_profiles_missing' => 'Chưa có hồ sơ sức khỏe',
            ],
            'Danh mục' => [
                'foods' => 'Thực phẩm',
                'dishes' => 'Món Việt',
                'restaurants' => 'Quán ăn',
            ],
            'Hoạt động' => [
                'searches' => 'Lượt tra cứu',
                'logs_today' => 'Nhật ký hôm nay',
                'logs_week' => 'Nhật ký tuần này',
            ],
        ];
    @endphp

    <div class="grid gap-5 lg:grid-cols-3">
        @foreach($charts as $title => $metrics)
            @php($maximum = max(1, ...array_values(array_intersect_key($stats, $metrics))))
            <section class="card">
                <h2 class="mb-4 text-xl font-bold">{{ __($title) }}</h2>
                <ul class="space-y-4">
                    @foreach($metrics as $key => $label)
                        <li>
                            <div class="mb-1 flex justify-between gap-3">
                                <span>{{ __($label) }}</span>
                                <strong>{{ number_format($stats[$key]) }}</strong>
                            </div>
                            <div class="admin-chart-track" aria-hidden="true">
                                <div class="admin-chart-bar" style="width: {{ 100 * $stats[$key] / $maximum }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-app-layout>
