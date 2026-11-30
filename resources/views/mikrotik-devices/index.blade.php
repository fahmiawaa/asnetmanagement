<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-xl font-semibold tracking-tight text-slate-900">
            {{ __('Perangkat MikroTik') }}
        </h2>
    </x-slot>

    <div class="space-y-4">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert">{{ session('error') }}</div>
        @endif

        @if (session('mikrotik_sync_result'))
            @php($syncResult = session('mikrotik_sync_result'))
            <section class="rounded-2xl border border-slate-200 bg-white p-5" aria-label="Hasil import MikroTik">
                <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Hasil Import {{ $syncResult['device'] }}</h3>
                        <p class="mt-1 text-xs text-slate-500">Koneksi berhasil dan data dibaca langsung dari router.</p>
                    </div>
                    <span class="inline-flex items-center rounded-md bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">Read-only berhasil</span>
                </div>
                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">PPP Profile</p><p class="mt-2 font-mono text-lg font-bold tabular-nums text-slate-900">{{ $syncResult['profiles']['created'] + $syncResult['profiles']['updated'] }}</p><p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $syncResult['profiles']['created'] }} baru · {{ $syncResult['profiles']['updated'] }} diperbarui</p></article>
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">PPP Secret</p><p class="mt-2 font-mono text-lg font-bold tabular-nums text-slate-900">{{ $syncResult['secrets']['created'] + $syncResult['secrets']['updated'] }}</p><p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $syncResult['secrets']['created'] }} baru · {{ $syncResult['secrets']['updated'] }} diperbarui</p></article>
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sesi aktif</p><p class="mt-2 font-mono text-lg font-bold tabular-nums text-slate-900">{{ $syncResult['sessions']['active'] }}</p><p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $syncResult['sessions']['created'] }} baru · {{ $syncResult['sessions']['updated'] }} diperbarui</p></article>
                </div>
                <p class="mt-4 text-xs text-slate-600">Profile baru masuk sebagai paket <b>inactive</b> dengan harga Rp0. Atur harga lalu aktifkan paket sebelum dipakai untuk billing.</p>
            </section>
        @endif

        <div>
            <a href="{{ route('mikrotik-devices.create') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">+ Tambah Perangkat</a>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <h2 class="text-sm font-semibold text-slate-900">Daftar Perangkat MikroTik</h2>
            <form method="GET" action="{{ route('mikrotik-devices.index') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, host, username..." class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">

                <select name="status" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua status</option>
                    <option value="unknown" @selected($status === 'unknown')>Unknown</option>
                    <option value="connected" @selected($status === 'connected')>Connected</option>
                    <option value="failed" @selected($status === 'failed')>Failed</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>

                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Cari / Filter</button>

                <a href="{{ route('mikrotik-devices.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Reset</a>
            </form>
        </section>

        @if ($devices->isEmpty())
            <p class="rounded-xl border border-slate-200 bg-white px-4 py-6 text-center text-xs text-slate-500">Belum ada perangkat MikroTik.</p>
        @else
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Host</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Port API</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">SSL</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Username</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Koneksi</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sinkronisasi Terakhir</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($devices as $device)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs font-semibold text-slate-900">{{ $device->name }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $device->host }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $device->api_port }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $device->use_ssl ? 'Ya' : 'Tidak' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $device->username }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $device->connection_status === 'connected' ? 'bg-emerald-600' : ($device->connection_status === 'failed' ? 'bg-red-600' : 'bg-slate-600') }}">{{ $device->connection_status }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ optional($device->last_sync_at)->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('mikrotik-devices.edit', $device) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Edit</a>
                                            <form action="{{ route('mikrotik-devices.test-connection', $device) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-[#026FAF] px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Uji Koneksi</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
            <div class="mt-4">{{ $devices->links() }}</div>
        @endif
    </div>
</x-app-layout>