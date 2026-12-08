<div x-data="notificationBell" @click.outside="open = false" @keydown.escape.stop="open = false; $refs.trigger.focus()" class="relative shrink-0">
    <button x-ref="trigger" type="button" @click="open = !open; if(open) refresh()" class="relative flex h-10 w-10 items-center justify-center rounded-full border border-white/50 text-white transition hover:bg-white/15" aria-label="{{ __('Thông báo') }}" :aria-expanded="open.toString()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>
        <span x-show="unread > 0" x-cloak x-text="unread > 99 ? '99+' : unread" class="absolute -right-2 -top-2 min-w-5 rounded-full bg-red-100 px-1 text-center text-xs font-bold leading-5 text-red-800"></span>
    </button>
    <div x-show="open" x-cloak x-transition.opacity class="fixed right-3 top-[4.5rem] md:absolute md:right-0 md:top-12 z-50 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-emerald-100 bg-white text-zinc-950 shadow-2xl dark:border-emerald-900 dark:bg-zinc-900 dark:text-white" role="region" aria-label="{{ __('Thông báo') }}">
        <div class="flex items-center justify-between border-b border-emerald-100 px-4 py-3 dark:border-emerald-900"><h2 class="font-bold">{{ __('Thông báo') }}</h2><span class="text-xs text-zinc-500" x-text="unread + ' {{ __('chưa đọc') }}'"></span></div>
        <div class="max-h-80 overflow-y-auto">
            <template x-if="items.length === 0"><p class="px-4 py-6 text-sm text-zinc-500">{{ __('Chưa có thông báo.') }}</p></template>
            <template x-for="item in items" :key="item.id"><button type="button" @click="read(item)" class="block w-full border-b border-zinc-100 px-4 py-3 text-left text-sm hover:bg-emerald-50 dark:border-zinc-800 dark:hover:bg-zinc-800" :class="item.read ? 'opacity-65' : 'font-semibold'"><span x-text="item.title" class="block"></span><span x-text="item.created_at" class="mt-1 block text-xs font-normal text-zinc-500"></span></button></template>
        </div>
        <a href="{{ route('notifications.history') }}" class="block border-t border-orange-100 px-4 py-3 text-center text-sm font-bold dark:border-zinc-700">
            {{ __('Xem tất cả thông báo') }}
        </a>
    </div>
</div>
