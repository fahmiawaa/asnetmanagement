<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <header class="mb-6">
        <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-sky-500">Akses Operator</p>
        <h1 class="mt-2 text-xl font-semibold tracking-tight text-slate-900">Masuk ke ASNet Billing</h1>
        <p class="mt-1 text-[13px] text-slate-500">Kelola tagihan, pelanggan, dan jaringan WiFi RT/RW Net.</p>
    </header>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="mb-1.5 block text-xs font-semibold text-slate-700" />
            <x-text-input id="email" class="block h-11 w-full rounded-lg border-slate-200 bg-white focus:border-[#026FAF] focus:ring-[#026FAF]" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="mb-1.5 block text-xs font-semibold text-slate-700" />
            <x-text-input id="password" class="block h-11 w-full rounded-lg border-slate-200 bg-white focus:border-[#026FAF] focus:ring-[#026FAF]" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
        </div>

        <label class="flex min-h-[44px] cursor-pointer items-center gap-2 text-xs text-slate-600" for="remember_me">
            <input id="remember_me" class="h-4 w-4 rounded border-slate-300 text-[#026FAF] focus:ring-[#026FAF]" type="checkbox" name="remember">
            <span>{{ __('Remember me') }}</span>
        </label>

        <div class="space-y-3 pt-1">
            @if (Route::has('password.request'))
                <div class="flex justify-end">
                    <a class="inline-flex min-h-[44px] items-center text-xs font-medium text-[#026FAF] hover:underline" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                </div>
            @endif

            <x-primary-button class="flex min-h-[44px] w-full justify-center rounded-lg bg-[#026FAF] text-xs font-semibold normal-case tracking-normal hover:bg-[#035C91] focus:ring-[#026FAF]">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
