<div class="flex gap-1" role="group" aria-label="{{ __('Ngôn ngữ') }}">
    <form method="POST" action="{{ route('locale.update') }}">
        @csrf
        <input type="hidden" name="locale" value="vi">
        <button type="submit" class="nav-icon locale-flag" aria-label="Tiếng Việt" title="Tiếng Việt"
            aria-pressed="{{ app()->isLocale('vi') ? 'true' : 'false' }}">
            <svg viewBox="0 0 30 20" aria-hidden="true">
                <rect width="30" height="20" rx="2" fill="#da251d"/>
                <path d="M15 3.5l1.5 4.6h4.9l-4 2.9 1.5 4.6-3.9-2.8-3.9 2.8 1.5-4.6-4-2.9h4.9z" fill="#ff0"/>
            </svg>
        </button>
    </form>
    <form method="POST" action="{{ route('locale.update') }}">
        @csrf
        <input type="hidden" name="locale" value="en">
        <button type="submit" class="nav-icon locale-flag" aria-label="English" title="English"
            aria-pressed="{{ app()->isLocale('en') ? 'true' : 'false' }}">
            <svg viewBox="0 0 30 20" aria-hidden="true">
                <rect width="30" height="20" fill="#012169"/>
                <path d="M0 0l30 20M30 0L0 20" stroke="#fff" stroke-width="4"/>
                <path d="M0 0l30 20M30 0L0 20" stroke="#c8102e" stroke-width="1.5"/>
                <path d="M15 0v20M0 10h30" stroke="#fff" stroke-width="6"/>
                <path d="M15 0v20M0 10h30" stroke="#c8102e" stroke-width="3.5"/>
            </svg>
        </button>
    </form>
</div>
