<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-xl border border-transparent bg-[#f26727] px-4 py-2 text-sm font-semibold text-white transition duration-150 hover:bg-[#d9551d] focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
