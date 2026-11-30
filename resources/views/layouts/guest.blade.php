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
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <div class="asnet-guest flex min-h-screen items-center justify-center px-4 py-10">
            <div class="w-full max-w-md">
                <div class="asnet-card p-6 sm:p-8">
                    <div class="mb-6 flex items-center gap-3 border-b border-slate-200 pb-5">
                        <img src="{{ asset('images/icons/asnet-mark.svg') }}" class="h-10 w-10 shrink-0" alt="ASNet">
                        <div class="min-w-0">
                            <strong class="block text-base font-semibold tracking-tight text-slate-900">ASNet Management</strong>
                            <small class="mt-0.5 block text-[11px] font-medium uppercase tracking-wider text-slate-400">Billing Console</small>
                        </div>
                    </div>
                    {{ $slot }}
                </div>
                <p class="mt-4 text-center text-[11px] text-slate-400">Secure operations workspace · ASNet</p>
            </div>
        </div>
    </body>
</html>
