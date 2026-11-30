<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 font-semibold text-xs text-slate-700 uppercase tracking-widest transition duration-150 ease-in-out hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#026FAF] focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
