<x-app-layout>
    @php
        /*
         * Defensive defaults keep the dashboard renderable while an old
         * cached route/controller is being replaced during local deployment.
         * The DashboardController still supplies the real values in normal use.
         */
        $stats = $stats ?? [];
        $stats += [
            'activeCustomers' => 0,
            'totalCustomers' => $stats['activeCustomers'] ?? 0,
            'unpaidInvoices' => 0,
            'overdueInvoices' => 0,
            'isolatedCustomers' => 0,
            'pendingPaymentAmount' => 0,
        ];
        $revenueByMonth = collect($revenueByMonth ?? []);
        if ($revenueByMonth->isEmpty()) {
            $revenueByMonth = collect(range(6, 0))->map(fn (int $monthsAgo): array => [
                'label' => now()->subMonths($monthsAgo)->translatedFormat('M'),
                'amount' => 0,
            ]);
        }
        $maxRevenue = $maxRevenue ?? max((float) $revenueByMonth->max('amount'), 1);
        $recentPayments = $recentPayments ?? collect();
        $priorityCustomers = $priorityCustomers ?? collect();
        $chartWidth = 1000;
        $chartHeight = 210;
        $chartPoints = $revenueByMonth->values()->map(function ($month, $index) use ($chartWidth, $chartHeight, $maxRevenue, $revenueByMonth) {
            $x = $revenueByMonth->count() > 1 ? ($index / ($revenueByMonth->count() - 1)) * $chartWidth : $chartWidth / 2;
            $y = $chartHeight - (($month['amount'] / max($maxRevenue, 1)) * 165) - 15;
            return number_format($x, 1, '.', '') . ',' . number_format($y, 1, '.', '');
        })->implode(' ');
        $areaPoints = '0,' . $chartHeight . ' ' . $chartPoints . ' ' . $chartWidth . ',' . $chartHeight;
        $currentRevenue = (float) $revenueByMonth->last()['amount'];
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Ringkasan Billing WiFi</h1>
            <p class="mt-1 text-[13px] text-slate-500">Pendapatan, status pelanggan, dan tagihan yang perlu ditindaklanjuti.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('customers.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Pelanggan baru</a>
            <a href="{{ route('invoices.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-100">Buat invoice</a>
        </div>
    </div>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Metrik utama">
        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pendapatan Bulan Ini</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-slate-900">Rp {{ number_format($currentRevenue, 0, ',', '.') }}</p>
            <div class="mt-3 flex items-center gap-2">
                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700">Terverifikasi</span>
                <span class="font-mono text-[10px] tabular-nums text-slate-400">{{ $revenueByMonth->last()['label'] }}</span>
            </div>
            <svg class="mt-3 h-7 w-full opacity-80" viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" preserveAspectRatio="none" aria-hidden="true">
                <polyline points="{{ $chartPoints }}" fill="none" stroke="#026FAF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
            </svg>
        </article>

        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan Aktif</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-slate-900">{{ number_format($stats['activeCustomers']) }}</p>
            <div class="mt-3">
                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700">Aktif</span>
                <span class="ml-2 font-mono text-[10px] tabular-nums text-slate-400">dari {{ number_format($stats['totalCustomers']) }} total</span>
            </div>
        </article>

        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan Terisolir</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-slate-900">{{ number_format($stats['isolatedCustomers']) }}</p>
            <div class="mt-3">
                <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2 py-0.5 text-[10px] font-medium text-red-700">Terisolir</span>
                <span class="ml-2 text-[10px] text-slate-400">Perlu penanganan</span>
            </div>
        </article>

        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tagihan Jatuh Tempo</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-slate-900">{{ number_format($stats['overdueInvoices']) }}</p>
            <div class="mt-3">
                <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-medium text-amber-700">Rp {{ number_format((float) $stats['pendingPaymentAmount'], 0, ',', '.') }}</span>
                <span class="ml-2 font-mono text-[10px] tabular-nums text-slate-400">{{ number_format($stats['unpaidInvoices']) }} belum bayar</span>
            </div>
        </article>
    </section>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <section class="asnet-card col-span-12 overflow-hidden lg:col-span-8" aria-labelledby="priority-heading">
            <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="priority-heading" class="text-sm font-semibold text-slate-900">Pelanggan Prioritas</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Tagihan jatuh tempo yang perlu ditindaklanjuti.</p>
                </div>
                <a href="{{ route('customers.index') }}" class="shrink-0 text-[11px] font-medium text-[#026FAF] hover:underline">Lihat pelanggan</a>
            </div>

            <div class="overflow-x-auto">
                <table class="asnet-table min-w-[720px]">
                    <thead class="bg-slate-100">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">No. Invoice</th>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                            <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nominal</th>
                            <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($priorityCustomers as $customer)
                            @foreach ($customer->invoices as $invoice)
                                <tr>
                                    <td class="px-4 py-2.5">
                                        <a href="{{ route('customers.show', $customer) }}" class="font-medium text-slate-900 hover:text-[#026FAF]">{{ $customer->name }}</a>
                                        <span class="mt-0.5 block text-[11px] text-slate-400">{{ $customer->internetPackage->name ?? 'Paket belum ditentukan' }}</span>
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[10px] font-medium {{ $customer->status === 'isolated' ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $customer->status === 'isolated' ? 'bg-red-600' : 'bg-emerald-600' }}"></span>
                                            {{ $customer->status === 'isolated' ? 'Terisolir' : 'Aktif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">
                                        {{ $invoice->invoice_number }}
                                        <span class="mt-0.5 block font-sans text-[10px] text-slate-400">{{ $invoice->status === 'overdue' ? 'Terlambat' : 'Belum bayar' }}</span>
                                    </td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-2.5 text-right font-mono text-xs font-medium tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2.5 text-right"><a href="{{ route('customers.show', $customer) }}" class="text-[11px] font-medium text-[#026FAF] hover:underline">Detail</a></td>
                                </tr>
                            @endforeach
                            @if ($customer->invoices->isEmpty())
                                <tr><td colspan="6" class="px-4 py-6 text-center text-xs text-slate-400">Tidak ada tagihan untuk {{ $customer->name }}.</td></tr>
                            @endif
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-xs text-slate-400">Tidak ada tagihan jatuh tempo saat ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">
                @forelse ($priorityCustomers as $customer)
                    @foreach ($customer->invoices as $invoice)
                        <article class="px-4 py-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ route('customers.show', $customer) }}" class="text-xs font-semibold text-slate-900 hover:text-[#026FAF]">{{ $customer->name }}</a>
                                    <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $customer->internetPackage->name ?? 'Paket belum ditentukan' }}</p>
                                </div>
                                <span class="inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $customer->status === 'isolated' ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' }}">{{ $customer->status === 'isolated' ? 'Terisolir' : 'Aktif' }}</span>
                            </div>
                            <div class="mt-3 flex items-end justify-between gap-3">
                                <div>
                                    <p class="font-mono text-[11px] tabular-nums text-slate-600">{{ $invoice->invoice_number }}</p>
                                    <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ optional($invoice->due_date)->translatedFormat('d M Y') }} · {{ $invoice->status === 'overdue' ? 'Terlambat' : 'Belum bayar' }}</p>
                                </div>
                                <p class="shrink-0 font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </article>
                    @endforeach
                    @if ($customer->invoices->isEmpty())
                        <p class="px-4 py-4 text-xs text-slate-400">Tidak ada tagihan untuk {{ $customer->name }}.</p>
                    @endif
                @empty
                    <p class="px-4 py-6 text-center text-xs text-slate-400">Tidak ada tagihan jatuh tempo saat ini.</p>
                @endforelse
            </div>
        </section>

        <section class="asnet-card col-span-12 flex flex-col overflow-hidden lg:col-span-4" aria-labelledby="recent-heading">
            <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div>
                    <h2 id="recent-heading" class="text-sm font-semibold text-slate-900">Pembayaran Terbaru</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Transaksi terverifikasi</p>
                </div>
                <a href="{{ route('payments.index') }}" class="shrink-0 text-[11px] font-medium text-[#026FAF] hover:underline">Semua</a>
            </div>
            <ul class="flex-1 divide-y divide-slate-100">
                @forelse ($recentPayments as $payment)
                    <li class="px-5 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-medium text-slate-900">{{ $payment->invoice->customer->name ?? '-' }}</p>
                                <p class="mt-1 truncate text-[11px] text-slate-400">
                                    {{ $payment->method ?? '-' }} ·
                                    <time datetime="{{ optional($payment->verified_at)->toIso8601String() }}" class="font-mono tabular-nums">{{ optional($payment->verified_at)->diffForHumans() }}</time>
                                </p>
                            </div>
                            <span class="shrink-0 font-mono text-xs font-semibold tabular-nums text-emerald-600">+Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</span>
                        </div>
                    </li>
                @empty
                    <li class="px-5 py-6 text-center text-xs text-slate-400">Belum ada pembayaran terverifikasi.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>
