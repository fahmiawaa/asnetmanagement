<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'ASNet Billing') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <div class="flex min-h-screen items-center justify-center px-4 py-10">
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                <div class="flex items-center gap-3 border-b border-slate-200 pb-5">
                    <img src="{{ asset('images/icons/asnet-mark.svg') }}" class="h-9 w-9 shrink-0" alt="ASNet">
                    <span>
                        <strong class="block text-sm font-semibold tracking-tight text-slate-900">ASNet Management</strong>
                        <small class="mt-0.5 block text-[10px] font-medium uppercase tracking-wider text-slate-400">Billing Console</small>
                    </span>
                </div>

                <h1 class="mt-6 text-xl font-semibold tracking-tight text-slate-900">Konsol operasional WiFi</h1>
                <p class="mt-2 text-[13px] leading-relaxed text-slate-500">Pantau jaringan, status pelanggan, dan tagihan dari satu ruang kerja.</p>

                <div class="mt-6">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Buka Ringkasan</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Masuk ke Konsol</a>
                    @endauth
                </div>
            </div>
        </div>
    </body>
</html>
