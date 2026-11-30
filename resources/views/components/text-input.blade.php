@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-[44px] rounded-lg border-slate-300 focus:border-[#026FAF] focus:ring-[#026FAF]']) }}>
