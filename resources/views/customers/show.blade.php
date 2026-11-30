<x-app-layout>
    @php
        $billingPayments = $customer->invoices
            ->flatMap(fn ($invoice) => $invoice->payments)
            ->sortByDesc('payment_date')
            ->values();
        $nextInvoice = $customer->invoices->first();
        $statusLabels = [
            'active' => 'Aktif',
            'inactive' => 'Nonaktif',
            'overdue' => 'Menunggak',
            'isolated' => 'Terisolir',
            'stopped' => 'Berhenti',
            'suspended' => 'Suspended',
            'unmapped' => 'Belum Dipetakan',
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-medium text-slate-400">Beranda / Pelanggan / Detail Pelanggan</p>
            <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Detail Pelanggan</h1>
        </div>
        <a href="{{ route('customers.edit', $customer) }}" class="asnet-btn asnet-btn-primary shrink-0">Edit Pelanggan</a>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="min-w-0 space-y-4">
            <section class="asnet-card p-5">
                <h2 class="text-sm font-semibold text-slate-900">Info Pelanggan</h2>
                <div class="mt-4 flex items-center gap-3 border-b border-slate-200 pb-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-sky-50 text-sm font-semibold text-[#026FAF]">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $customer->name }}</p>
                        <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $customer->customer_code }}</p>
                    </div>
                    <span class="ml-auto inline-flex shrink-0 items-center rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $customer->status === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : ($customer->status === 'isolated' ? 'border-red-200 bg-red-50 text-red-700' : 'border-slate-200 bg-slate-100 text-slate-600') }}">{{ $statusLabels[$customer->status] ?? $customer->status }}</span>
                </div>
                <dl class="mt-4 space-y-3 text-xs">
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Email</dt><dd class="min-w-0 break-all text-right font-mono tabular-nums text-slate-900">{{ $customer->user->email ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">WhatsApp</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->whatsapp_number ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="shrink-0 text-slate-500">Alamat</dt><dd class="min-w-0 text-right text-slate-900">{{ $customer->address ?? '-' }}</dd></div>
                </dl>
            </section>

            <section class="asnet-card p-5">
                <h2 class="text-sm font-semibold text-slate-900">Info Jaringan</h2>
                <dl class="mt-4 space-y-3 text-xs">
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Paket Internet</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->internetPackage->name ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Harga Paket</dt><dd class="text-right font-mono tabular-nums text-slate-900">Rp {{ number_format((float) ($customer->internetPackage->price ?? 0), 0, ',', '.') }} / bulan</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Kecepatan</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->internetPackage->download_speed ?? '-' }} DL / {{ $customer->internetPackage->upload_speed ?? '-' }} UL</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Username PPPoE</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->pppoeAccount->username ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">IP Address</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->pppoeAccount->remote_address ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">IP Lokal</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->pppoeAccount->local_address ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">MAC / Serial ONT</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->ontDevice->serial_number ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Router</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->pppoeAccount->mikrotikDevice->name ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Service</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->pppoeAccount->service ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Provision</dt><dd class="text-right font-medium text-slate-900">{{ ucfirst($customer->pppoeAccount->provision_status ?? '-') }}</dd></div>
                </dl>
            </section>

            <section class="asnet-card p-5">
                <h2 class="text-sm font-semibold text-slate-900">Lokasi</h2>
                @if ($customer->latitude && $customer->longitude)
                    <div id="customer-detail-map" class="mt-4 h-40 overflow-hidden rounded-lg border border-slate-200 bg-slate-100"></div>
                @else
                    <p class="mt-4 text-xs text-slate-400">Lokasi pelanggan belum ditentukan.</p>
                @endif
                <p class="mt-3 text-xs text-slate-600">{{ $customer->address ?? '-' }}</p>
            </section>

            <section class="asnet-card p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-slate-900">Perangkat ONT</h2>
                    @if ($customer->ontDevice)<a href="{{ route('ont-devices.show', $customer->ontDevice) }}" class="text-[11px] font-medium text-[#026FAF] hover:underline">Lihat Detail ONT</a>@endif
                </div>
                @if ($customer->ontDevice)
                    <dl class="mt-4 space-y-3 text-xs">
                        <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Serial</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->ontDevice->serial_number ?? '-' }}</dd></div>
                        <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Perangkat</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ trim(($customer->ontDevice->manufacturer ?? '').' '.($customer->ontDevice->product_class ?? '')) ?: '-' }}</dd></div>
                        <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Status ACS</dt><dd class="text-right"><span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-700">{{ ucfirst($customer->ontDevice->connection_status) }}</span></dd></div>
                        <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">RX Power</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->ontDevice->rx_power_dbm !== null ? number_format((float) $customer->ontDevice->rx_power_dbm, 2).' dBm' : 'Tidak valid' }}</dd></div>
                    </dl>
                @else
                    <p class="mt-4 text-xs text-slate-400">Pelanggan belum dipetakan ke ONT.</p>
                @endif
            </section>
        </div>

        <div class="min-w-0 space-y-4">
            <section class="asnet-card p-5">
                <h2 class="text-sm font-semibold text-slate-900">Ikhtisar Tagihan</h2>
                <div class="mt-4 grid grid-cols-1 gap-x-4 gap-y-5 sm:grid-cols-2">
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</p><p class="mt-2 font-mono text-base font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $totalBilled, 0, ',', '.') }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Dibayar</p><p class="mt-2 font-mono text-base font-semibold tabular-nums text-emerald-600">Rp {{ number_format((float) $totalPaid, 0, ',', '.') }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Belum Dibayar</p><p class="mt-2 font-mono text-base font-semibold tabular-nums text-amber-600">Rp {{ number_format((float) $totalOutstanding, 0, ',', '.') }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo Berikutnya</p><p class="mt-2 font-mono text-sm tabular-nums text-slate-900">{{ optional($nextInvoice?->due_date)->translatedFormat('d F Y') ?? '-' }}</p></div>
                </div>
            </section>

            <section class="asnet-card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Faktur Terbaru</h2>
                    <a href="{{ route('invoices.index', ['q' => $customer->customer_code]) }}" class="text-[11px] font-medium text-[#026FAF] hover:underline">Lihat Semua Faktur</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="asnet-table min-w-[560px]">
                        <thead class="bg-slate-100">
                            <tr>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">No. Faktur</th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                                <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($customer->invoices->take(3) as $invoice)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $invoice->invoice_number }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->period_start)->format('d M Y') }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->format('d M Y') }}</td>
                                    <td class="px-4 py-2.5 text-right font-mono text-xs font-medium tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2.5"><span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $invoice->status === 'paid' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : ($invoice->status === 'overdue' ? 'border-red-200 bg-red-50 text-red-700' : 'border-amber-200 bg-amber-50 text-amber-700') }}">{{ ucfirst($invoice->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada faktur.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="asnet-card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Riwayat Pembayaran</h2>
                    <a href="{{ route('payments.index', ['q' => $customer->customer_code]) }}" class="text-[11px] font-medium text-[#026FAF] hover:underline">Lihat Semua Pembayaran</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="asnet-table min-w-[560px]">
                        <thead class="bg-slate-100">
                            <tr>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">ID Pembayaran</th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                                <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($billingPayments->take(3) as $payment)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($payment->payment_date)->format('d M Y') }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ strtoupper($payment->method) }}</td>
                                    <td class="px-4 py-2.5 text-right font-mono text-xs font-medium tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2.5"><span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $payment->status === 'verified' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">{{ ucfirst($payment->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    @if ($customer->latitude && $customer->longitude)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const element = document.getElementById('customer-detail-map');
                if (!element || !window.L) return;
                const map = L.map(element, { zoomControl: false, attributionControl: true }).setView([{{ $customer->latitude }}, {{ $customer->longitude }}], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
                L.marker([{{ $customer->latitude }}, {{ $customer->longitude }}]).addTo(map);
            });
        </script>
    @endif
</x-app-layout>
