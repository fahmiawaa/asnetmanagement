<x-app-layout>
    <div class="space-y-4">
        <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Sesi PPPoE Aktif</h2>
                <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-500">{{ $sessions->count() }} Sesi Aktif</p>
            </div>
        </div>
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('pppoe-accounts.sessions') }}" class="flex flex-col gap-2 sm:flex-row">
                    <select name="device_id" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 sm:w-72"><option value="">MikroTik Router: [Semua Perangkat]</option>@foreach ($devices as $device)<option value="{{ $device->id }}" @selected((string) $deviceId === (string) $device->id)>{{ $device->name }}</option>@endforeach</select>
                    <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Segarkan</button>
                </form>
                <strong class="font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $sessions->count() }} Sesi Aktif</strong>
            </div>
            @if ($error)<div class="mx-4 mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">{{ $error }}</div>@endif
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama Pengguna</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Alamat IP</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Waktu Aktif</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">ID Pemanggil</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Profil</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sinkron Terakhir</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($sessions as $session)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $session['name'] ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-700">{{ $session['customer'] ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $session['device'] ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $session['address'] ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $session['uptime'] ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $session['caller-id'] ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $session['profile'] ?? $session['service'] ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ optional($session['last-synced-at'] ?? null)->format('d/m/Y H:i:s') ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right"><button type="button" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-slate-400" disabled>Putuskan</button></td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-4 py-6 text-center text-xs text-slate-400">{{ $deviceId ? 'Tidak ada sesi PPPoE aktif pada perangkat ini.' : 'Belum ada snapshot sesi aktif. Jalankan sinkronisasi MikroTik.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
