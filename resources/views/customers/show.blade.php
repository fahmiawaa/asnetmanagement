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
            <p class="font-mono text-[11px] font-medium text-slate-400">Beranda / Pelanggan / Detail Pelanggan</p>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Detail Pelanggan</h2>
                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $customer->status === 'active' ? 'bg-emerald-600' : ($customer->status === 'isolated' ? 'bg-red-600' : 'bg-slate-600') }}">{{ $statusLabels[$customer->status] ?? $customer->status }}</span>
            </div>
        </div>
        <a href="{{ route('customers.edit', $customer) }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Edit Pelanggan</a>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="min-w-0 space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Data Pelanggan</h2>
                <div class="mt-4 flex items-center gap-3 border-b border-slate-200 pb-4">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-slate-100 text-sm font-semibold text-slate-700">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $customer->name }}</p>
                        <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $customer->customer_code }}</p>
                    </div>
                </div>
                <dl class="mt-4 space-y-3 text-xs">
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Email</dt><dd class="min-w-0 break-all text-right font-mono tabular-nums text-slate-900">{{ $customer->user->email ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">WhatsApp</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $customer->whatsapp_number ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="shrink-0 text-slate-500">Alamat</dt><dd class="min-w-0 text-right text-slate-900">{{ $customer->address ?? '-' }}</dd></div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Data Jaringan</h2>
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

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Lokasi</h2>
                @if ($customer->latitude && $customer->longitude)
                    <div id="customer-detail-map" class="mt-4 h-40 overflow-hidden rounded-lg border border-slate-200 bg-slate-100"></div>
                @else
                    <p class="mt-4 text-xs text-slate-400">Lokasi pelanggan belum ditentukan.</p>
                @endif
                <p class="mt-3 text-xs text-slate-600">{{ $customer->address ?? '-' }}</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-slate-900">Perangkat ONT</h2>
                    @if ($customer->ontDevice)<a href="{{ route('ont-devices.show', $customer->ontDevice) }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Lihat Detail ONT</a>@endif
                </div>
                @if ($customer->ontDevice)
                    <dl class="mt-4 grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                        <div><dt class="text-slate-500">Serial</dt><dd class="mt-1 font-mono tabular-nums text-slate-900">{{ $customer->ontDevice->serial_number ?? '-' }}</dd></div>
                        <div><dt class="text-slate-500">Perangkat</dt><dd class="mt-1 font-mono tabular-nums text-slate-900">{{ trim(($customer->ontDevice->manufacturer ?? '').' '.($customer->ontDevice->product_class ?? '')) ?: '-' }}</dd></div>
                        <div><dt class="text-slate-500">Status ACS</dt><dd class="mt-1"><span class="inline-flex items-center rounded-md bg-slate-900 px-2 py-0.5 text-[10px] font-semibold text-white">{{ ucfirst($customer->ontDevice->connection_status) }}</span></dd></div>
                        <div><dt class="text-slate-500">RX Power</dt><dd class="mt-1 font-mono tabular-nums text-slate-900">{{ $customer->ontDevice->rx_power_dbm !== null ? number_format((float) $customer->ontDevice->rx_power_dbm, 2).' dBm' : 'Tidak valid' }}</dd></div>
                    </dl>
                @else
                    <p class="mt-4 text-xs text-slate-400">Pelanggan belum dipetakan ke ONT.</p>
                @endif
            </section>
        </div>

        <div class="min-w-0 space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Ikhtisar Tagihan</h2>
                <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</p><p class="mt-2 font-mono text-base font-bold tabular-nums text-slate-900">Rp {{ number_format((float) $totalBilled, 0, ',', '.') }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Dibayar</p><p class="mt-2 font-mono text-base font-bold tabular-nums text-emerald-600">Rp {{ number_format((float) $totalPaid, 0, ',', '.') }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Belum Dibayar</p><p class="mt-2 font-mono text-base font-bold tabular-nums text-red-600">Rp {{ number_format((float) $totalOutstanding, 0, ',', '.') }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo Berikutnya</p><p class="mt-2 font-mono text-sm tabular-nums text-slate-900">{{ optional($nextInvoice?->due_date)->translatedFormat('d F Y') ?? '-' }}</p></div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Riwayat Tagihan</h2>
                    <a href="{{ route('invoices.index', ['q' => $customer->customer_code]) }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Lihat Semua Faktur</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($customer->invoices->take(3) as $invoice)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $invoice->invoice_number }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $invoice->status === 'paid' ? 'bg-emerald-600' : ($invoice->status === 'overdue' ? 'bg-red-600' : 'bg-amber-600') }}">{{ ucfirst($invoice->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada faktur.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Riwayat Pembayaran</h2>
                    <a href="{{ route('payments.index', ['q' => $customer->customer_code]) }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Lihat Semua Pembayaran</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">ID Pembayaran</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($billingPayments->take(3) as $payment)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($payment->payment_date)->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $payment->status === 'verified' ? 'bg-emerald-600' : 'bg-amber-600' }}">{{ ucfirst($payment->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada pembayaran.</td></tr>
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
