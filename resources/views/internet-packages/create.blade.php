<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Tambah Paket Internet') }}</h2>
    </x-slot>

    <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Paket Internet</h2>
            <p class="mt-1 text-[11px] text-slate-500">Tentukan kode, kecepatan, dan harga paket.</p>
        </div>

        <form method="POST" action="{{ route('internet-packages.store') }}" class="p-5 sm:p-6">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="min-w-0">
                    <label for="package_code" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode Paket</label>
                    <input type="text" name="package_code" id="package_code" value="{{ old('package_code') }}" placeholder="Contoh: PKT-10M" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
                    @error('package_code') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="name" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama Paket</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Paket 10 Mbps" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
                    @error('name') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="download_speed" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kecepatan Download</label>
                    <input type="text" name="download_speed" id="download_speed" value="{{ old('download_speed') }}" placeholder="Contoh: 10 Mbps" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
                    @error('download_speed') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="upload_speed" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kecepatan Upload</label>
                    <input type="text" name="upload_speed" id="upload_speed" value="{{ old('upload_speed') }}" placeholder="Contoh: 5 Mbps" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
                    @error('upload_speed') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="price" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Harga Bulanan</label>
                    <input type="number" name="price" id="price" value="{{ old('price') }}" placeholder="Contoh: 100000" min="0" step="0.01" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
                    @error('price') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="mikrotik_profile" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Profile MikroTik</label>
                    <input type="text" name="mikrotik_profile" id="mikrotik_profile" value="{{ old('mikrotik_profile') }}" placeholder="Contoh: paket-10m" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                    @error('mikrotik_profile') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="status" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Paket</label>
                    <select name="status" id="status" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                        <option value="inactive" @selected(old('status') === 'inactive')>Tidak Aktif</option>
                    </select>
                    @error('status') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="description" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" placeholder="Keterangan paket internet" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-200 pt-5">
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Paket</button>
                <a href="{{ route('internet-packages.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </section>
</x-app-layout>