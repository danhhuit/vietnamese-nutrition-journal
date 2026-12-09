@props(['item', 'grams' => null])

@php
    $dish = $item instanceof \App\Models\Dish;
    $type = $dish ? 'dish' : 'restaurant';
    $catalog = $dish ? 'dishes' : 'restaurants';
    $favorited = (bool) $item->is_favorited;
    $favoriteCount = (int) $item->favorites_count;
    $titleId = 'share-'.$type.'-'.$item->id;
    $pdfGrams = $grams !== null && $grams >= 1 && $grams <= 3000 ? ['grams' => $grams] : [];
    $maps = ! $dish && filled($item->address) ? $item->mapsUrl() : null;
    $shareText = $dish ? '' : implode("\n", array_filter([$item->name, $item->address, $maps ? 'Google Maps: '.$maps : null]));
@endphp

<div class="catalog-actions">
    @auth
        <form method="POST" action="{{ route('favorites.toggle', [$type, $item->id]) }}" data-nutrition-ajax data-favorite-toggle>
            @csrf
            <input type="hidden" name="favorite" value="{{ $favorited ? '0' : '1' }}">
            <button type="submit" class="catalog-action favorite-action" aria-pressed="{{ $favorited ? 'true' : 'false' }}"
                aria-label="{{ __('Yêu thích') }}: {{ $item->name }}" title="{{ __('Yêu thích') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                <span data-favorite-count aria-live="polite">{{ $favoriteCount }}</span>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="catalog-action favorite-action" aria-label="{{ __('Đăng nhập để yêu thích') }}: {{ $item->name }}" title="{{ __('Đăng nhập để yêu thích') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg>
            <span>{{ $favoriteCount }}</span>
        </a>
    @endauth

    <div x-data="catalogShare" data-share-url="{{ route('catalog.share', [$catalog, $item->id], absolute: false) }}"
        data-share-name="{{ $item->name }}" data-share-text="{{ $shareText }}"
        data-pdf-url="{{ $dish ? route('dishes.pdf', ['dish' => $item, ...$pdfGrams], absolute: false) : '' }}"
        data-pdf-name="dinh-duong-mon-{{ $item->id }}.pdf"
        data-share-copied="{{ __('Đã sao chép nội dung.') }}"
        data-share-ready="{{ __('Bạn có thể sao chép nội dung bên dưới.') }}"
        data-share-unavailable="{{ __('Không thể chia sẻ trực tiếp. Bạn có thể tải PDF.') }}">
        <button type="button" class="catalog-action" aria-haspopup="dialog" @click="show()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15V3m-4 4 4-4 4 4M6 10H4v11h16V10h-2"/></svg>
            {{ __('Chia sẻ') }}
            @if(config('catalog_features.show_share_stats') && isset($item->shares_count))
                <span data-share-count title="{{ __('Lượt chia sẻ qua app') }}" aria-label="{{ __('Lượt chia sẻ qua app') }}: {{ (int) $item->shares_count }}">· {{ (int) $item->shares_count }}</span>
            @endif
        </button>
        <dialog x-ref="dialog" class="catalog-share-dialog" aria-labelledby="{{ $titleId }}" @click.self="$refs.dialog.close()">
            <div class="catalog-share-content">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="{{ $titleId }}" class="panel-title">{{ $dish ? __('Chia sẻ món ăn') : __('Chia sẻ quán ăn') }}</h2>
                    <form method="dialog" data-no-loading><button type="submit" autofocus class="catalog-action" aria-label="{{ __('Đóng') }}">×</button></form>
                </div>
                <div class="share-preview">
                    <p class="font-bold wrap-anywhere">{{ $item->name }}</p>
                    @if($dish)
                        <p class="text-muted text-sm">{{ __('Khẩu phần: :grams g', ['grams' => $pdfGrams['grams'] ?? $item->serving_grams]) }}</p>
                        <p class="text-muted text-sm">{{ __('Khẩu phần, dưỡng chất, nhãn dị ứng và nguồn dữ liệu.') }}</p>
                    @else
                        <p class="text-muted text-sm">{{ $item->address }}</p>
                        @if($maps)<a class="nutrition-value mt-1 inline-block text-sm" href="{{ $maps }}" rel="noopener noreferrer" target="_blank">{{ __('Mở Google Maps') }}</a>@endif
                    @endif
                </div>
                <div class="grid gap-2">
                    @if($dish)
                        <button type="button" x-cloak x-show="file || loadingFile" :disabled="!file" class="btn" @click="shareFile()" x-text="loadingFile ? @js(__('Đang chuẩn bị PDF…')) : @js(__('Chia sẻ PDF dinh dưỡng'))"></button>
                        <a class="btn" :class="{ 'btn': !file && !loadingFile, 'btn-secondary': file || loadingFile }" href="{{ route('dishes.pdf', ['dish' => $item, ...$pdfGrams]) }}" download>{{ __('Tải PDF dinh dưỡng') }}</a>
                        <p class="text-muted text-sm">{{ __('Có thể đính kèm PDF vào tin nhắn hoặc email.') }}</p>
                    @else
                        <button type="button" x-cloak x-show="canShare" class="btn" @click="shareText()">{{ __('Chia sẻ thông tin quán') }}</button>
                        <button type="button" x-ref="copyButton" :class="canShare ? 'btn-secondary' : 'btn'" @click="copyText()">{{ __('Sao chép nội dung') }}</button>
                        <textarea x-ref="manual" x-cloak x-show="manualCopy" class="input" rows="4" readonly aria-label="{{ __('Nội dung chia sẻ') }}">{{ $shareText }}</textarea>
                    @endif
                    <p class="text-muted text-sm" role="status" x-show="message" x-cloak x-text="message"></p>
                </div>
            </div>
        </dialog>
    </div>
</div>
