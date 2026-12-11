<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-bold">Quản lý người dùng</h1></x-slot>

    <form class="card mb-5"><label class="label" for="user-search">Tìm người dùng</label><div class="grid grid-cols-[minmax(0,1fr)_auto] items-end gap-3 sm:max-w-lg"><input id="user-search" name="q" class="input" value="{{ request('q') }}" placeholder="Tên hoặc email"><button class="btn">Tìm</button></div></form>
    <div class="space-y-4">
        @foreach($users as $user)
            <article data-user-card x-data="{ expanded: false }" class="card p-0 overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                    <div class="min-w-0 wrap-anywhere"><h2 class="panel-title">{{ $user->name }}</h2><p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $user->email }} · {{ $user->role }} · {{ $user->status }}</p>@unless($user->isAdmin())<p class="mt-1 text-xs text-zinc-600 dark:text-zinc-300">{{ __('Hồ sơ sức khỏe') }}: {{ $user->healthProfile ? __('Đã thiết lập') : __('Chưa thiết lập') }}</p>@endunless</div>
                    <div class="flex items-center gap-3">
                        @if(auth()->user()->canAccess('view_activity'))<a class="text-sm underline" href="{{ route('admin.activity.index', ['user_id'=>$user->id]) }}">Xem nhật ký</a>@endif
                        <button data-user-card-toggle type="button" class="flex h-10 w-10 items-center justify-center rounded-full border border-emerald-200 text-emerald-800 transition hover:bg-emerald-100 dark:border-emerald-800 dark:text-emerald-200 dark:hover:bg-emerald-900" @click="expanded = !expanded" :aria-expanded="expanded.toString()" aria-controls="user-controls-{{ $user->id }}" aria-label="Mở hoặc thu gọn tài khoản {{ $user->name }}">
                            <svg x-show="!expanded" class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 7 5 5 5-5"/></svg>
                            <svg x-show="expanded" x-cloak class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 5-5 5 5"/></svg>
                        </button>
                    </div>
                </div>
                <div id="user-controls-{{ $user->id }}" x-show="expanded" x-cloak x-transition.opacity.duration.200ms class="border-t border-emerald-100 p-5 dark:border-emerald-950">
                    @if(auth()->user()->is($user))
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Đây là tài khoản đang đăng nhập. Hãy dùng trang cá nhân để đổi thông tin của chính bạn.</p>
                    @else
                        <div class="grid gap-4 md:grid-cols-3">
                            @if(auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('admin.users.group',$user) }}">@csrf @method('PATCH')<label class="label">Nhóm quyền</label><div class="flex gap-2"><select name="permission_group_id" class="input"><option value="">Không có</option>@foreach($groups as $group)<option value="{{ $group->id }}" @selected($user->permission_group_id === $group->id)>{{ $group->name }}</option>@endforeach</select><button class="btn-secondary">Lưu</button></div></form>
                                <form method="POST" action="{{ route('admin.users.password',$user) }}">@csrf @method('PATCH')<label class="label">Mật khẩu mới</label><input name="password" type="password" minlength="12" class="input" autocomplete="new-password" required><input name="password_confirmation" type="password" minlength="12" class="input mt-2" placeholder="Nhập lại mật khẩu" autocomplete="new-password" required><button class="btn-secondary mt-2">Đổi mật khẩu</button></form>
                            @endif
                            @unless($user->isAdmin())<form method="POST" action="{{ route('admin.users.toggle-status',$user) }}">@csrf @method('PATCH')<label class="label">Trạng thái tài khoản</label><button class="btn-secondary">{{ $user->status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}</button></form>@endunless
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
</x-app-layout>
