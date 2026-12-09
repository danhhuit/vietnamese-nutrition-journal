<button {{ $attributes->merge(['type' => 'submit', 'class' => 'action-delete']) }}>
    {{ $slot }}
</button>
