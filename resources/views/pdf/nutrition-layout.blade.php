<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <style>
        @font-face { font-family: Source; src: url("{{ str_replace('\\', '/', public_path('fonts/source-sans-pro/SourceSansPro-Regular.ttf')) }}") format("truetype"); }
        @font-face { font-family: Source; src: url("{{ str_replace('\\', '/', public_path('fonts/source-sans-pro/SourceSansPro-Bold.ttf')) }}") format("truetype"); font-weight: bold; }
        @page { margin: 35pt 42pt; }
        body { font: 12pt Source, DejaVu Sans, sans-serif; color: #3c2a1d; }
        header { border-top: 5pt solid #176347; border-bottom: 1pt solid #ead9c6; padding: 10pt 0; }
        header span { float: right; color: #176347; font-size: 10pt; }
        h1 { margin: 12pt 0 2pt; font-size: 25pt; line-height: 1.15; word-wrap: break-word; }
        h2 { font-size: 15pt; margin: 13pt 0 5pt; }
        p { margin: 4pt 0; word-wrap: break-word; }
        .muted { color: #69594b; }
        .metric { background: #e9f5ed; color: #116346; padding: 7pt 10pt; margin-top: 9pt; }
        .metric strong { float: right; }
        table { border-collapse: collapse; width: 100%; }
        td, th { border-bottom: 1pt solid #ead9c6; padding: 4pt 8pt; text-align: left; }
        th { background: #fff1e0; }
        th:last-child, td:last-child { text-align: right; }
        .callout { background: #fff1e0; padding: 7pt 10pt; margin-top: 9pt; }
        footer { margin-top: 13pt; padding-top: 8pt; border-top: 1pt solid #ead9c6; color: #69594b; font-size: 10pt; }
    </style>
</head>
<body>
    <header><strong>{{ __('Dinh dưỡng Việt') }}</strong><span>@yield('kind')</span></header>
    @yield('content')
    <footer>{{ __('Số liệu mang tính tham khảo, không thay thế tư vấn của bác sĩ hoặc chuyên gia dinh dưỡng.') }}</footer>
</body>
</html>
