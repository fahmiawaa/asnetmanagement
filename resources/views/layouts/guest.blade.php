<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/icons/asnet-mark.svg') }}">
        <title>{{ config('app.name', 'ASNet Billing') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <div class="grid min-h-screen lg:grid-cols-2">
            <aside class="hidden flex-col justify-between bg-[#090D16] p-10 text-white lg:flex">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3" aria-label="ASNet Management">
                    <img src="{{ asset('images/icons/asnet-mark.svg') }}" class="h-10 w-10 brightness-0 invert" alt="ASNet">
                    <span>
                        <strong class="block text-base font-semibold tracking-tight">ASNet Management</strong>
                        <small class="mt-0.5 block text-[10px] font-medium uppercase tracking-wider text-slate-500">Billing Console</small>
                    </span>
                </a>

                <div class="max-w-md">
                    <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-sky-400">NOC / Billing Console</p>
                    <h2 class="mt-4 text-3xl font-semibold leading-tight tracking-tight">Pantau jaringan dan pendapatan dalam satu layar.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-400">Operasi WiFi, status pelanggan, dan tagihan hadir bersamaan untuk keputusan yang cepat.</p>
                </div>
            </aside>

            <main class="flex items-center justify-center px-4 py-10 sm:px-6">
                <div class="w-full max-w-md">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                        {{ $slot }}
                    </div>
                    <p class="mt-4 text-center text-[11px] text-slate-400">Secure operations workspace · ASNet</p>
                </div>
            </main>
        </div>
    </body>
</html>
