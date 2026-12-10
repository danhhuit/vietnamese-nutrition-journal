<div x-data="{ languageOpen: false }" class="relative" @click.outside="languageOpen = false"
    @keydown.escape.stop="if (languageOpen) { languageOpen = false; $refs.languageButton.focus() }">
    <button type="button" x-ref="languageButton" class="nav-icon" aria-label="{{ __('Ngôn ngữ') }}"
        title="{{ __('Ngôn ngữ') }}" aria-controls="navigation-language"
        :aria-expanded="languageOpen.toString()" @click="languageOpen = !languageOpen">
        <x-language-flag :locale="app()->getLocale()" />
    </button>
    <div id="navigation-language" x-show="languageOpen" x-cloak
        class="nav-account-panel absolute right-0 top-full mt-2 grid gap-1 rounded-xl border border-orange-100 bg-white p-2 text-sm shadow-lg dark:border-zinc-700 dark:bg-zinc-900">
        @foreach(['vi' => 'Tiếng Việt', 'en' => 'English'] as $locale => $label)
            <form method="POST" action="{{ route('locale.update') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $locale }}">
                <button type="submit" lang="{{ $locale }}" @if(app()->isLocale($locale)) aria-current="true" @endif
                    class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-orange-50 aria-[current=true]:font-bold dark:hover:bg-zinc-800">
                    <span class="inline-flex w-5 shrink-0"><x-language-flag :locale="$locale" /></span>
                    {{ $label }}
                </button>
            </form>
        @endforeach
    </div>
</div>
