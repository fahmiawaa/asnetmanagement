<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-xl font-semibold tracking-tight text-slate-900">
            {{ __('Edit Perangkat MikroTik') }}
        </h2>
    </x-slot>

    <div class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert">{{ session('error') }}</div>
            @endif

            <div class="mb-6 border-b border-slate-200 pb-5">
                <h3 class="text-lg font-semibold text-slate-900">Edit {{ $mikrotikDevice->name }}</h3>
                <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-500">Status koneksi: {{ $mikrotikDevice->connection_status }}</p>
            </div>

            <form method="POST" action="{{ route('mikrotik-devices.update', $mikrotikDevice) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama Perangkat</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $mikrotikDevice->name) }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="host" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">IP Address atau Hostname</label>
                        <input type="text" name="host" id="host" value="{{ old('host', $mikrotikDevice->host) }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        @error('host') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="api_port" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Port API</label>
                        <input type="number" name="api_port" id="api_port" value="{{ old('api_port', $mikrotikDevice->api_port) }}" min="1" max="65535" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        <p class="mt-1 text-[11px] text-slate-400">API biasa: 8728. API-SSL: 8729.</p>
                        @error('api_port') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="flex min-h-[44px] items-center gap-2 self-end text-xs text-slate-700">
                            <input type="checkbox" name="use_ssl" value="1" @checked(old('use_ssl', $mikrotikDevice->use_ssl)) class="h-4 w-4 rounded border-slate-300 text-[#026FAF] focus:ring-[#026FAF]">
                            <span>Gunakan API-SSL</span>
                        </label>
                    </div>

                    <div>
                        <label for="username" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Username API MikroTik</label>
                        <input type="text" name="username" id="username" value="{{ old('username', $mikrotikDevice->username) }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        @error('username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Password API MikroTik</label>
                        <input type="password" name="password" id="password" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                        <p class="mt-1 text-[11px] text-slate-400">Kosongkan jika tidak ingin mengubah password.</p>
                        @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="notes" class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</label>
                        <textarea name="notes" id="notes" rows="4" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">{{ old('notes', $mikrotikDevice->notes) }}</textarea>
                        @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Perubahan</button>
                    <a href="{{ route('mikrotik-devices.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>