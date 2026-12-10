@props(['item', 'type'])

@php($favorited = (bool) $item->is_favorited)
@php($favoriteCount = (int) $item->favorites_count)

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
