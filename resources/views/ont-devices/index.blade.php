<x-app-layout>
    @php
        $sortUrl = function (string $key) use ($sort, $direction): string {
            $nextDirection = $sort === $key && $direction === 'asc' ? 'desc' : 'asc';

            return route('ont-devices.index', array_merge(
                request()->except(['page', 'sort', 'direction']),
                ['sort' => $key, 'direction' => $nextDirection]
            ));
        };
        $arrow = fn (string $key): string => $sort === $key ? ($direction === 'asc' ? '▲' : '▼') : '';
    @endphp

    <div class="space-y-4">
        <div class="mb-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">ONT Devices</h2>
            </div>
        </div>

        @if ($syncStale)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800" role="status">
                @if ($servers->isEmpty())
                    Belum ada server GenieACS aktif. Data ONT di bawah adalah snapshot lokal terakhir.
                @else
                    Sinkronisasi GenieACS sudah lebih dari {{ config('genieacs.sync_max_age_minutes') }} menit atau belum pernah berjalan. Status ONT di bawah mungkin tidak terkini.
                @endif
            </div>
        @endif

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total ONT</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">{{ $stats['total'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Online</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-emerald-700">{{ $stats['online'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Warning</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-amber-600">{{ $stats['warning'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Offline</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-red-600">{{ $stats['offline'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">RX Kritis</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-red-600">{{ $stats['critical'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Belum Dipetakan</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">{{ $stats['unmapped'] }}</p><p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $stats['mapped_percent'] }}% sudah dipetakan</p></div>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <form method="GET" action="{{ route('ont-devices.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
                <label class="flex min-w-0 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]">
                    <img src="{{ asset('images/icons/search.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt="">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari pelanggan, serial, MAC, IP, PPPoE..." aria-label="Cari ONT" maxlength="100" class="h-11 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
                </label>
                <select name="status" aria-label="Filter status" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua Status</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="quality" aria-label="Filter kualitas RX" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua Kualitas RX</option>
                    @foreach ($qualityLabels as $value => $label)
                        <option value="{{ $value }}" @selected($quality === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="pon_mode" aria-label="Filter PON mode" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua PON</option>
                    <option value="gpon" @selected($ponMode === 'gpon')>GPON</option>
                    <option value="epon" @selected($ponMode === 'epon')>EPON</option>
                    <option value="unknown" @selected($ponMode === 'unknown')>Unknown</option>
                </select>
                <select name="mapping" aria-label="Filter mapping" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua Mapping</option>
                    <option value="mapped" @selected($mapping === 'mapped')>Sudah dipetakan</option>
                    <option value="unmapped" @selected($mapping === 'unmapped')>Belum dipetakan</option>
                </select>
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
            </form>

            @error('sort')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
            @error('direction')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror

            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('serial') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">Serial {{ $arrow('serial') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('customer') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">Pelanggan {{ $arrow('customer') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('manufacturer') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">Vendor {{ $arrow('manufacturer') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('product_class') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">Model {{ $arrow('product_class') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('pon_mode') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">PON {{ $arrow('pon_mode') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('rx_power') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">RX Power {{ $arrow('rx_power') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('status') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">Status {{ $arrow('status') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500"><a href="{{ $sortUrl('last_inform') }}" class="inline-flex min-h-[44px] items-center hover:text-[#026FAF]">Last Inform {{ $arrow('last_inform') }}</a></th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($ontDevices as $ont)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <p class="font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $ont->serial_number ?? '-' }}</p>
                                        <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ $ont->pon_mac ?? $ont->genieacs_device_id }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        @if ($ont->customer)
                                            <p class="text-xs font-semibold text-slate-900">{{ $ont->customer->name }}</p>
                                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ $ont->customer->customer_code }}@if ($ont->customer->pppoeAccount) · {{ $ont->customer->pppoeAccount->username }}@endif</p>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-slate-600 px-2 py-0.5 text-[10px] font-semibold text-white">Belum dipetakan</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $ont->manufacturer ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $ont->product_class ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ strtoupper($ont->pon_mode) }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        @if ($ont->rx_power_dbm !== null)
                                            <p class="font-mono text-xs font-semibold tabular-nums {{ $ont->rx_power_quality === 'good' ? 'text-emerald-700' : ($ont->rx_power_quality === 'warning' ? 'text-amber-600' : 'text-red-600') }}">{{ number_format((float) $ont->rx_power_dbm, 2) }} dBm</p>
                                            <p class="mt-0.5 text-[11px] text-slate-400">{{ $qualityLabels[$ont->rx_power_quality] ?? $ont->rx_power_quality }}</p>
                                        @else
                                            <span class="text-xs text-slate-400">Tidak valid</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $ont->connection_status === 'online' ? 'bg-emerald-600' : ($ont->connection_status === 'warning' ? 'bg-amber-600' : ($ont->connection_status === 'offline' || $ont->connection_status === 'critical' ? 'bg-red-600' : 'bg-slate-600')) }}">{{ $statusLabels[$ont->connection_status] ?? $ont->connection_status }}</span></td>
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
                                <tr><td colspan="9" class="px-4 py-6 text-center text-xs text-slate-400">Tidak ada ONT yang cocok dengan filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $ontDevices->firstItem() ?? 0 }}-{{ $ontDevices->lastItem() ?? 0 }} dari {{ $ontDevices->total() }} data</p>
                    <div class="min-w-0">{{ $ontDevices->onEachSide(1)->links() }}</div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
