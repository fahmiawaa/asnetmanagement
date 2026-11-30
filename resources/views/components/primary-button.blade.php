<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-[44px] items-center justify-center rounded-lg border border-transparent bg-[#026FAF] px-4 py-2 font-semibold text-xs text-white uppercase tracking-widest transition duration-150 ease-in-out hover:bg-[#035C91] focus:bg-[#035C91] active:bg-[#035C91] focus:outline-none focus:ring-2 focus:ring-[#026FAF] focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
