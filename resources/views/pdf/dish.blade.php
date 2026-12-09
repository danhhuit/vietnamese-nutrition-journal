@extends('pdf.nutrition-layout')

@section('title'){{ $dish->name }}@endsection
@section('kind', __('Phiếu dinh dưỡng món ăn'))

@section('content')
    <h1>{{ $dish->name }}</h1>
    <p class="muted">{{ __('Khẩu phần: :grams g', ['grams' => $grams]) }}</p>
    @if($dish->description)<p>{{ $dish->description }}</p>@endif
    <p class="metric">{{ __('Năng lượng mỗi khẩu phần') }} <strong>{{ $nutrition['calories'] }} kcal</strong></p>

    <h2>{{ __('Thành phần dinh dưỡng') }}</h2>
    <table>
        <thead><tr><th>{{ __('Dưỡng chất') }}</th><th>{{ __('Hàm lượng') }}</th></tr></thead>
        <tbody>
            @foreach(['protein_g' => [__('Protein'), 'g'], 'fat_g' => [__('Chất béo'), 'g'], 'carb_g' => [__('Tinh bột'), 'g'], 'fiber_g' => [__('Chất xơ'), 'g'], 'sodium_mg' => [__('Natri'), 'mg'], 'sugar_g' => [__('Đường'), 'g']] as $field => [$label, $unit])
                <tr><td>{{ $label }}</td><td>{{ $dish->$field === null ? __('Chưa có dữ liệu') : $nutrition[$field].' '.$unit }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2>{{ __('Thông tin dị ứng') }}</h2>
    <p>{{ $dish->allergies->pluck('name')->join(', ') ?: __('Chưa có nhãn dị ứng cho món này.') }}</p>
    <p class="muted">{{ __('Vui lòng kiểm tra nguyên liệu và gia vị thực tế tại nơi chế biến.') }}</p>
    <h2>{{ __('Nguyên liệu tham khảo') }}</h2>
    <p>{{ $dish->ingredients->pluck('name')->join(', ') ?: __('Chưa đối chiếu công thức nguyên liệu cho món này.') }}</p>
    <p class="callout"><strong>{{ __('Nguồn dữ liệu') }}</strong> · {{ $dish->data_source ?: __('Chưa có nguồn dữ liệu xác minh.') }}. {{ __('Giá trị có thể thay đổi theo cách chế biến và khẩu phần.') }}</p>
@endsection
