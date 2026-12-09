<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-bold">{{ __('Thông báo') }}</h1></x-slot>

    <section class="card mx-auto max-w-3xl">
        <ul class="divide-y divide-orange-100 dark:divide-zinc-700">
            @forelse($notifications as $notice)
                @php($url = $notice->data['url'] ?? null)
                <li @class(['notification-item flex flex-wrap items-center justify-between gap-3 px-3 py-4', 'notification-item-unread' => $notice->unread()])>
                    <div>
                        @if(is_string($url) && preg_match('~^/(?![/\\\\])~', $url))
                            <a class="font-bold underline" href="{{ $url }}">{{ __($notice->data['title'] ?? '') }}</a>
                        @else
                            <p class="font-bold">{{ __($notice->data['title'] ?? '') }}</p>
                        @endif
                        @if(filled($notice->data['body'] ?? null))
                            <p class="mt-1 whitespace-pre-line">{{ __($notice->data['body']) }}</p>
                        @endif
                        <time class="text-muted text-sm" datetime="{{ $notice->created_at?->toAtomString() }}">{{ $notice->created_at?->isoFormat('LLL') }}</time>
                    </div>
                    @if($notice->unread())
                        <form method="POST" action="{{ route('notifications.read', $notice->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn-secondary" type="submit">{{ __('Đánh dấu đã đọc') }}</button>
                        </form>
                    @else
                        <span class="badge">{{ __('Đã đọc') }}</span>
                    @endif
                </li>
            @empty
                <li class="empty-state">{{ __('Chưa có thông báo.') }}</li>
            @endforelse
        </ul>
        <div class="mt-4">{{ $notifications->links() }}</div>
    </section>
</x-app-layout>
