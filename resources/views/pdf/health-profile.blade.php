@extends('pdf.nutrition-layout')

@section('title', __('Tóm tắt hồ sơ sức khỏe'))
@section('kind', __('Tài liệu cá nhân'))

@section('content')
    <h1>{{ __('Tóm tắt hồ sơ sức khỏe') }}</h1>
    <p class="muted">{{ __('Ngày xuất') }} · {{ $exportedAt->format('d/m/Y') }}</p>
    @php($goals = ['maintain' => __('Duy trì'), 'lose' => __('Giảm cân'), 'gain' => __('Tăng cơ')])

    <h2>{{ __('Thể trạng và mục tiêu') }}</h2>
    <table>
        <tbody>
            <tr><td>{{ __('Chiều cao') }}</td><td>{{ $profile->height_cm }} cm</td></tr>
            <tr><td>{{ __('Cân nặng hiện tại') }}</td><td>{{ $profile->weight_kg }} kg</td></tr>
            <tr><td>{{ __('Mục tiêu') }}</td><td>{{ $goals[$profile->goal] ?? __('Chưa có dữ liệu') }}</td></tr>
            <tr><td>{{ __('Cân nặng mục tiêu') }}</td><td>{{ $profile->target_weight_kg === null ? __('Chưa có dữ liệu') : $profile->target_weight_kg.' kg' }}</td></tr>
            <tr><td>{{ __('Thời hạn mục tiêu') }}</td><td>{{ $profile->target_date?->format('d/m/Y') ?? __('Chưa có dữ liệu') }}</td></tr>
        </tbody>
    </table>

    <h2>{{ __('Chỉ tiêu hằng ngày đã lưu') }}</h2>
    <table>
        <tbody>
            @foreach(['daily_calorie_target' => [__('Năng lượng'), 'kcal'], 'protein_target_g' => [__('Protein'), 'g'], 'fat_target_g' => [__('Chất béo'), 'g'], 'carb_target_g' => [__('Tinh bột'), 'g'], 'water_target_ml' => [__('Nước uống'), 'ml']] as $field => [$label, $unit])
                <tr><td>{{ $label }}</td><td>{{ $profile->$field === null ? __('Chưa có dữ liệu') : $profile->$field.' '.$unit }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2>{{ __('Dị ứng đã khai báo') }}</h2>
    <p>{{ $profile->allergies->pluck('name')->join(', ') ?: __('Chưa khai báo dị ứng.') }}</p>
    <p class="callout">{{ __('Bản tóm tắt từ thông tin đã lưu trong hồ sơ của bạn.') }}</p>
@endsection
