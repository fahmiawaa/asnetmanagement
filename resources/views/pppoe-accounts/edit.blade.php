<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-xl font-semibold tracking-tight text-slate-900">
            {{ __('Edit Akun PPPoE') }}
        </h2>
    </x-slot>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="mb-6 border-b border-slate-200 pb-5">
            <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat: {{ $pppoeAccount->mikrotikDevice->name ?? '-' }}</p>
            <h3 class="mt-2 font-mono text-2xl font-bold tabular-nums text-slate-900">{{ $pppoeAccount->username }}</h3>
            <p class="mt-2 text-xs text-slate-500">
                Perubahan akan dikirim ke MikroTik jika
                <code>MIKROTIK_ALLOW_REAL_ACTIONS=true</code>.
            </p>
        </div>

        <form method="POST" action="{{ route('pppoe-accounts.update', $pppoeAccount) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="username" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Username PPPoE</label>
                    <input type="text" name="username" id="username" value="{{ old('username', $pppoeAccount->username) }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                    @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Password PPPoE</label>
                    <input type="password" name="password" id="password" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" autocomplete="new-password">
                    <p class="mt-1 text-[11px] text-slate-400">Kosongkan jika password tidak diubah.</p>
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="service" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Service</label>
                    <input type="text" name="service" id="service" value="{{ old('service', $pppoeAccount->service ?: 'pppoe') }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                    @error('service') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="profile" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Profile MikroTik</label>
                    <input type="text" name="profile" id="profile" value="{{ old('profile', $pppoeAccount->profile) }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                    @error('profile') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="local_address" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Local Address</label>
                    <input type="text" name="local_address" id="local_address" value="{{ old('local_address', $pppoeAccount->local_address) }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                    @error('local_address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="remote_address" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Remote Address</label>
                    <input type="text" name="remote_address" id="remote_address" value="{{ old('remote_address', $pppoeAccount->remote_address) }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                    @error('remote_address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-5">
                <label for="comment" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</label>
                <textarea name="comment" id="comment" rows="4" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">{{ old('comment', $pppoeAccount->comment) }}</textarea>
                @error('comment') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan dan Sinkronkan</button>
                <a href="{{ route('pppoe-accounts.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </section>
</x-app-layout>