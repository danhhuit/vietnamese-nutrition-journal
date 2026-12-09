@props(['href', 'iconOnly' => false])

<a href="{{ $href }}" data-brand-style="{{ $iconOnly ? 'mark' : 'lockup' }}"
    @if($iconOnly) aria-label="{{ __('Dinh dưỡng Việt') }}" @endif
    {{ $attributes->class('site-brand') }}>
    <x-application-logo />
    @unless($iconOnly)
        <span class="site-brand-name">{{ __('Dinh dưỡng Việt') }}<span class="site-brand-period" aria-hidden="true">.</span></span>
    @endunless
</a>
