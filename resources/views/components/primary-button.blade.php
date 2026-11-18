<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-lg border border-transparent bg-[#2A8627] px-4 py-2 text-sm font-semibold text-white transition duration-150 hover:bg-[#216d20] focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
