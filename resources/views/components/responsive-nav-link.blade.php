@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block min-h-[44px] w-full border-l-4 border-[#026FAF] bg-slate-100 ps-3 pe-4 py-2 text-start text-base font-medium text-[#026FAF] transition duration-150 ease-in-out focus:bg-slate-100 focus:text-[#026FAF] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#026FAF]'
            : 'block min-h-[44px] w-full border-l-4 border-transparent ps-3 pe-4 py-2 text-start text-base font-medium text-slate-600 transition duration-150 ease-in-out hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800 focus:bg-slate-50 focus:text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#026FAF]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
