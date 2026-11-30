<x-app-layout>
    <div class="space-y-4">
        <div class="mb-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Gangguan Optik &amp; ONT</h2>
                <p class="mt-1 text-[13px] text-slate-500">Daftar perangkat dengan status offline atau redaman di luar ambang normal.</p>
            </div>
        </div>

        @if (! $alertsEnabled)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800" role="status">
                Notifikasi alert ONT sedang dinonaktifkan melalui konfigurasi <code>GENIEACS_ALERTS_ENABLED</code>.
            </div>
        @endif

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Offline</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-red-600">{{ $stats['offline'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Missing</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-amber-600">{{ $stats['missing'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Redaman Kritis</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-red-600">{{ $stats['critical'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Redaman Overload</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-amber-600">{{ $stats['overload'] }}</p></div>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <form method="GET" action="{{ route('optical-alerts.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,16rem)_auto] sm:items-center">
                <select name="type" aria-label="Filter jenis gangguan" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="all" @selected($type === 'all')>Semua Gangguan</option>
                    <option value="offline" @selected($type === 'offline')>Offline / Missing</option>
                    <option value="optical" @selected($type === 'optical')>Redaman Bermasalah</option>
                </select>
                <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
            </form>

            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Node</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">RX Power</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Last Inform</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($alerts as $ont)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <p class="font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $ont->serial_number ?? $ont->genieacs_device_id }}</p>
                                        <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ $ont->pon_mac ?? $ont->genieacs_device_id }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        @if ($ont->customer)
                                            <p class="text-xs font-semibold text-slate-900">{{ $ont->customer->name }}</p>
                                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ $ont->customer->customer_code }}</p>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-slate-600 px-2 py-0.5 text-[10px] font-semibold text-white">Belum dipetakan</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        @if ($ont->networkNode)
                                            <p class="text-xs text-slate-700">{{ $ont->networkNode->name }}</p>
                                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ strtoupper($ont->networkNode->type) }}</p>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $ont->connection_status === 'online' ? 'bg-emerald-600' : ($ont->connection_status === 'warning' ? 'bg-amber-600' : 'bg-red-600') }}">{{ $statusLabels[$ont->connection_status] ?? $ont->connection_status }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        @if ($ont->rx_power_dbm !== null)
                                            <p class="font-mono text-xs font-semibold tabular-nums {{ $ont->rx_power_quality === 'good' ? 'text-emerald-600' : ($ont->rx_power_quality === 'warning' ? 'text-amber-600' : 'text-red-600') }}">{{ number_format((float) $ont->rx_power_dbm, 2) }} dBm</p>
                                            <p class="mt-0.5 text-[11px] text-slate-400">{{ $qualityLabels[$ont->rx_power_quality] ?? $ont->rx_power_quality }}</p>
                                        @else
                                            <span class="text-xs text-slate-400">Tidak valid</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">
                                        @if ($ont->last_inform_at)
                                            <span title="{{ $ont->last_inform_at->format('d M Y H:i:s') }}">{{ $ont->last_inform_at->diffForHumans() }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        <a href="{{ route('ont-devices.show', $ont) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50"><img src="{{ asset('images/icons/eye.svg') }}" class="mr-1 h-4 w-4 opacity-60" alt=""> Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Tidak ada gangguan tercatat. Semua ONT dalam kondisi normal.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $alerts->firstItem() ?? 0 }}-{{ $alerts->lastItem() ?? 0 }} dari {{ $alerts->total() }} data</p>
                    <div class="min-w-0">{{ $alerts->onEachSide(1)->links() }}</div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
