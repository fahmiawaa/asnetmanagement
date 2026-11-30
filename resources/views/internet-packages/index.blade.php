<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Paket Internet') }}</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-sm font-semibold text-slate-900">Daftar Paket Internet ASNet</h2>
                <p class="mt-1 text-[11px] text-slate-500">Kelola paket dan kecepatan layanan pelanggan.</p>
            </div>
            <a href="{{ route('internet-packages.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">+ Tambah Paket</a>
        </div>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <form method="GET" action="{{ route('internet-packages.index') }}" class="grid grid-cols-1 items-center gap-3 border-b border-slate-200 px-5 py-4 md:grid-cols-4">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode, nama, speed, profile..." class="min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                <select name="status" class="min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                    <option value="">Semua status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                </select>
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Cari / Filter</button>
                <a href="{{ route('internet-packages.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Reset</a>
            </form>

            @if ($packages->isEmpty())
                <div class="px-5 py-8 text-center">
                    <p class="text-xs text-slate-500">Belum ada data paket internet.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode Paket</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama Paket</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Download</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Upload</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Harga</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Profile MikroTik</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sumber</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($packages as $package)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-700">{{ $package->package_code }}</td>
                                    <td class="px-4 py-2.5 text-xs font-medium text-slate-900">{{ $package->name }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $package->download_speed }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $package->upload_speed }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $package->price, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] tabular-nums text-slate-600">{{ $package->mikrotik_profile ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $package->status === 'active' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white' }}">{{ $package->status }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-[11px] text-slate-600">
                                        @if ($package->sync_source === 'mikrotik')
                                            MikroTik: {{ $package->mikrotikDevice->name ?? '-' }}
                                            <br>
                                            <span class="font-mono tabular-nums text-slate-400">{{ optional($package->last_synced_at)->format('d-m-Y H:i') ?? '-' }}</span>
                                        @else
                                            Manual
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('internet-packages.edit', $package) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Edit</a>
                                            <form action="{{ route('internet-packages.destroy', $package) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan paket ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-red-600 px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-red-700">Nonaktifkan</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-200 px-5 py-3">{{ $packages->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>