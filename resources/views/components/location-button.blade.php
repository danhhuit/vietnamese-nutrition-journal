@props(['iconOnly' => false])

<form x-data="currentLocation" x-ref="locationForm" method="GET" action="{{ route('restaurants.google') }}" class="relative shrink-0"
      data-unsupported-location="{{ __('Trình duyệt không hỗ trợ định vị.') }}"
      data-denied-location="{{ __('Bạn chưa cho phép truy cập vị trí.') }}"
      data-failed-location="{{ __('Không thể xác định vị trí. Hãy bật định vị và thử lại.') }}">
    <input type="hidden" name="latitude">
    <input type="hidden" name="longitude">
    <button type="button" class="nav-cta inline-flex min-h-10 items-center gap-1.5 whitespace-nowrap"
            title="{{ __('Cập nhật vị trí') }}" aria-label="{{ __('Cập nhật vị trí') }}" @click="locate()" :disabled="locating" :aria-busy="locating">
        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
        @unless ($iconOnly)
            <span x-show="!locating">{{ __('Cập nhật vị trí') }}</span>
            <span x-show="locating" x-cloak>{{ __('Đang xác định vị trí...') }}</span>
        @endunless
    </button>
    <p x-show="locationError" x-cloak x-text="locationError" role="alert" class="absolute right-0 top-full z-50 mt-2 w-56 rounded-lg bg-red-50 p-3 text-sm text-red-900 shadow"></p>
</form>
