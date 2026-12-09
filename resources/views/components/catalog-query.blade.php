@props(['id', 'type' => null, 'value' => '', 'placeholder' => '', 'label' => null])

<div x-data="catalogSuggestions" @focusout="onBlur($event)" @click.outside="close()"
    class="catalog-query min-w-0 flex-1" data-suggest-url="{{ route('search.suggest', absolute: false) }}"
    data-suggest-type="{{ $type }}" data-suggest-count="{{ __(':count gợi ý') }}">
    <input id="{{ $id }}" name="q" class="input" value="{{ $value }}" placeholder="{{ $placeholder }}"
        @if($label) aria-label="{{ $label }}" @endif
        maxlength="100" autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false"
        aria-controls="{{ $id }}-suggestions" :aria-expanded="String(open)"
        :aria-activedescendant="open && active >= 0 ? '{{ $id }}-suggestion-' + active : null"
        x-ref="input" @input="queue()" @focus="queue()"
        @keydown.arrow-down="move($event, 1)" @keydown.arrow-up="move($event, -1)"
        @keydown.enter="choose($event)" @keydown.escape="dismiss($event)">
    <div x-cloak x-show="open" class="catalog-results">
        <ul id="{{ $id }}-suggestions" role="listbox" aria-label="{{ __('Gợi ý tìm kiếm') }}">
            <template x-for="(item, index) in items" :key="item.url">
                <li role="presentation">
                    <a :id="'{{ $id }}-suggestion-' + index" role="option" :aria-selected="String(index === active)"
                        tabindex="-1" :href="item.url" @mousedown.prevent @mousemove="active = index"
                        class="catalog-result" :class="{ 'is-active': index === active }">
                        <span class="min-w-0"><strong class="block wrap-anywhere" x-text="item.name"></strong><small class="text-muted block" x-text="item.description"></small></span>
                        <span class="badge shrink-0" x-text="item.label"></span>
                    </a>
                </li>
            </template>
        </ul>
        <button type="submit" class="catalog-all" @mousedown.prevent>{{ __('Xem tất cả kết quả') }} <span aria-hidden="true">→</span></button>
    </div>
    <span class="sr-only" aria-live="polite" x-text="announcement"></span>
</div>
