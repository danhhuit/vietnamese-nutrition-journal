<x-app-layout>
    <x-slot name="header"><h1 class="text-2xl font-bold">Quản lý người dùng</h1></x-slot>

    <form method="GET" action="{{ route('admin.users.index') }}" class="card mb-5">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div><label class="label" for="user-search">Tên hoặc email</label><input id="user-search" name="q" class="input" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm người dùng"></div>
            <div><label class="label" for="user-role">Vai trò</label><select id="user-role" name="role" class="input"><option value="">Tất cả vai trò</option><option value="user" @selected(($filters['role'] ?? '') === 'user')>Người dùng</option><option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Quản trị viên</option></select></div>
            <div><label class="label" for="user-status">Trạng thái</label><select id="user-status" name="status" class="input"><option value="">Tất cả trạng thái</option><option value="active" @selected(($filters['status'] ?? '') === 'active')>Đang hoạt động</option><option value="locked" @selected(($filters['status'] ?? '') === 'locked')>Đã khóa</option></select></div>
            <div><label class="label" for="user-profile">Hồ sơ sức khỏe</label><select id="user-profile" name="profile" class="input"><option value="">Tất cả</option><option value="yes" @selected(($filters['profile'] ?? '') === 'yes')>Đã thiết lập</option><option value="no" @selected(($filters['profile'] ?? '') === 'no')>Chưa thiết lập</option></select></div>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-3"><button class="btn">Lọc</button><a class="btn-secondary" href="{{ route('admin.users.index') }}">Xóa lọc</a><span class="text-sm text-zinc-600 dark:text-zinc-300">{{ number_format($users->total()) }} kết quả</span></div>
    </form>
    <div class="space-y-4">
        @foreach($users as $user)
            <article data-user-card x-data="{ expanded: false }" class="card p-0 overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                    <div class="min-w-0 wrap-anywhere"><h2 class="panel-title">{{ $user->name }}</h2><p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $user->email }} · {{ $user->role }} <span class="ml-1 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-900 dark:bg-emerald-900 dark:text-emerald-100' : 'bg-red-100 text-red-900 dark:bg-red-950 dark:text-red-200' }}">{{ $user->status === 'active' ? __('Đang hoạt động') : __('Đã khóa') }}</span></p>@unless($user->isAdmin())<p class="mt-1 text-xs text-zinc-600 dark:text-zinc-300">{{ __('Hồ sơ sức khỏe') }}: {{ $user->healthProfile ? __('Đã thiết lập') : __('Chưa thiết lập') }}</p>@endunless</div>
                    <div class="flex items-center gap-3">
                        <a class="text-sm underline" href="{{ route('admin.activity.index', ['user_id' => $user->id]) }}">Xem nhật ký</a>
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
                        <div class="grid gap-4 md:grid-cols-2">
                            <form method="POST" action="{{ route('admin.users.password', $user) }}">
                                @csrf
                                @method('PATCH')
                                <label class="label" for="user-password-{{ $user->id }}">Mật khẩu mới</label>
                                <x-text-input id="user-password-{{ $user->id }}" name="password" type="password" minlength="12" maxlength="128" autocomplete="new-password" required />
                                <p class="mt-1 text-xs text-zinc-600 dark:text-zinc-300">{{ __('Mật khẩu từ 12 đến 128 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.') }}</p>
                                <x-text-input name="password_confirmation" type="password" minlength="12" maxlength="128" class="mt-2" placeholder="Nhập lại mật khẩu" aria-label="Nhập lại mật khẩu" autocomplete="new-password" required />
                                <button class="btn-secondary mt-2">Đổi mật khẩu</button>
                            </form>
                            @unless($user->isAdmin())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <p class="label">Trạng thái tài khoản</p>
                                    <button class="btn-secondary">{{ $user->status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}</button>
                                </form>
                            @endunless
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
</x-app-layout>
