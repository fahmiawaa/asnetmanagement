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

    @php
        $previousRevenue = (float) ($revenueByMonth->count() > 1 ? $revenueByMonth->get($revenueByMonth->count() - 2)['amount'] : 0);
        $trendPercent = $previousRevenue > 0 ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 : null;
        $trackedCustomers = max((int) $stats['activeCustomers'] + (int) $stats['isolatedCustomers'], 1);
        $activePercent = (int) round(((int) $stats['activeCustomers'] / $trackedCustomers) * 100);
    @endphp

    <h2 class="sr-only">Ringkasan operasional ASNet</h2>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <section class="min-w-0 rounded-2xl border border-slate-800 bg-[#0B1120] p-6 text-white lg:col-span-7" aria-labelledby="telemetry-heading">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <h2 id="telemetry-heading" class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pendapatan Bulan Ini</h2>
                    <p class="mt-3 font-mono text-3xl font-bold tabular-nums tracking-tight sm:text-4xl">Rp {{ number_format($currentRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-lg bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">Kas terverifikasi</span>
                    @if ($trendPercent !== null)
                        <span class="inline-flex items-center rounded-lg border border-slate-700 bg-slate-800 px-2 py-0.5 font-mono text-[10px] tabular-nums {{ $trendPercent >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $trendPercent >= 0 ? '+' : '' }}{{ number_format($trendPercent, 1, ',', '.') }}% dari bulan lalu
                        </span>
                    @else
                        <span class="text-[10px] text-slate-500">Perbandingan bulan lalu belum tersedia</span>
                    @endif
                </div>
            </div>

            <div class="mt-8" x-data="{ active: null }">
                <div class="flex h-40 items-end gap-1.5 sm:gap-2.5" role="img" aria-label="Tren pendapatan bulanan">
                    @foreach ($revenueByMonth as $month)
                        @php $barHeight = max(3, (float) $month['amount'] / max((float) $maxRevenue, 1) * 100); @endphp
                        <button type="button" class="group relative flex h-full min-h-[44px] flex-1 flex-col justify-end rounded-t-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#026FAF]" @mouseenter="active = {{ $loop->index }}" @mouseleave="active = null" @focus="active = {{ $loop->index }}" @blur="active = null" @click="active = active === {{ $loop->index }} ? null : {{ $loop->index }}" :aria-expanded="active === {{ $loop->index }} ? 'true' : 'false'" aria-label="{{ $month['label'] }}: Rp {{ number_format((float) $month['amount'], 0, ',', '.') }}">
                            <span class="relative block w-full rounded-t-md bg-sky-500/80 transition-colors duration-150 group-hover:bg-sky-400" style="height: {{ $barHeight }}%">
                                <span x-show="active === {{ $loop->index }}" style="display: none;" class="pointer-events-none absolute bottom-full left-1/2 z-20 mb-2 -translate-x-1/2 whitespace-nowrap rounded-lg border border-slate-700 bg-slate-900 px-2 py-1 font-mono text-[10px] tabular-nums text-white">{{ $month['label'] }}: Rp {{ number_format((float) $month['amount'], 0, ',', '.') }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
                <div class="mt-3 flex gap-1.5 sm:gap-2.5" aria-hidden="true">
                    @foreach ($revenueByMonth as $month)
                        <span class="flex-1 text-center font-mono text-[10px] tabular-nums text-slate-500">{{ $month['label'] }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-5" aria-labelledby="cluster-heading">
            <h2 id="cluster-heading" class="text-sm font-semibold text-slate-900">Status Jaringan &amp; Billing</h2>
            <p class="mt-1 text-[11px] text-slate-500">Komposisi pelanggan dan tagihan aktif.</p>

            <div class="mt-6">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="font-semibold uppercase tracking-wider text-slate-500">Rasio Pelanggan</span>
                    <span class="font-mono tabular-nums text-slate-600">{{ $activePercent }}% aktif</span>
                </div>
                <div class="mt-2 flex h-3 w-full overflow-hidden rounded-lg bg-slate-100" role="img" aria-label="{{ $activePercent }} persen aktif, {{ 100 - $activePercent }} persen terisolir">
                    <span class="block h-full bg-emerald-600 transition-all duration-150" style="width: {{ $activePercent }}%"></span>
                    <span class="block h-full bg-red-600 transition-all duration-150" style="width: {{ 100 - $activePercent }}%"></span>
                </div>
                <div class="mt-2 flex items-center justify-between font-mono text-[10px] tabular-nums text-slate-400">
                    <span>Aktif {{ number_format($stats['activeCustomers']) }}</span>
                    <span>Terisolir {{ number_format($stats['isolatedCustomers']) }}</span>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-3 border-t border-slate-200 pt-5 sm:grid-cols-3">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Aktif</p>
                    <p class="mt-1 font-mono text-lg font-bold tabular-nums text-emerald-700">{{ number_format($stats['activeCustomers']) }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Terisolir</p>
                    <p class="mt-1 font-mono text-lg font-bold tabular-nums text-red-600">{{ number_format($stats['isolatedCustomers']) }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Belum Lunas</p>
                    <p class="mt-1 font-mono text-sm font-bold tabular-nums text-slate-900">Rp {{ number_format((float) $stats['pendingPaymentAmount'], 0, ',', '.') }}</p>
                    <p class="mt-1 font-mono text-[10px] tabular-nums text-slate-400">{{ number_format($stats['overdueInvoices']) }} overdue · {{ number_format($stats['unpaidInvoices']) }} unpaid</p>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-200 pt-5">
                <a href="{{ route('customers.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">+ Pelanggan Baru</a>
                <a href="{{ route('invoices.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Kelola Tagihan</a>
                <a href="{{ route('payments.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Verifikasi</a>
            </div>
        </section>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white lg:col-span-8" aria-labelledby="priority-heading">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div class="min-w-0">
                    <h2 id="priority-heading" class="text-sm font-semibold text-slate-900">Tagihan Jatuh Tempo &amp; Pelanggan Prioritas</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Tagihan yang perlu ditindaklanjuti hari ini.</p>
                </div>
                <a href="{{ route('customers.index') }}" class="inline-flex min-h-[44px] items-center px-1 text-[11px] font-medium text-[#026FAF] hover:underline">Lihat pelanggan</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nominal</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($priorityCustomers as $customer)
                            @foreach ($customer->invoices as $invoice)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="px-4 py-2.5">
                                        <div class="flex items-center gap-3">
                                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-slate-100 text-[11px] font-semibold text-slate-700">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                            <div class="min-w-0">
                                                <a href="{{ route('customers.show', $customer) }}" class="block min-h-[44px] truncate text-xs font-semibold leading-[44px] text-slate-900 hover:text-[#026FAF]">{{ $customer->name }}</a>
                                                <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $customer->internetPackage->name ?? 'Paket belum ditentukan' }} <span class="font-mono tabular-nums">IP {{ $customer->pppoeAccount->remote_address ?? '-' }}</span></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $customer->status === 'isolated' ? 'bg-red-600 text-white' : 'bg-emerald-600 text-white' }}">{{ $customer->status === 'isolated' ? 'Terisolir' : 'Aktif' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">
                                        {{ $invoice->invoice_number }}
                                        <span class="mt-0.5 block font-sans text-[10px] text-slate-400">{{ $invoice->status === 'overdue' ? 'Terlambat' : 'Belum bayar' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->translatedFormat('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        <a href="{{ route('customers.show', $customer) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Detail</a>
                                    </td>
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
        </section>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white lg:col-span-4" aria-labelledby="recent-heading">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div class="min-w-0">
                    <h2 id="recent-heading" class="text-sm font-semibold text-slate-900">Aktivitas Pembayaran Terbaru</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Transaksi terverifikasi</p>
                </div>
                <a href="{{ route('payments.index') }}" class="inline-flex min-h-[44px] items-center px-1 text-[11px] font-medium text-[#026FAF] hover:underline">Semua</a>
            </div>

            <ol class="relative px-5 py-5">
                <span class="absolute bottom-5 left-[25px] top-5 w-px bg-slate-200" aria-hidden="true"></span>
                @forelse ($recentPayments as $payment)
                    <li class="relative flex gap-3 pb-6 last:pb-0">
                        <span class="relative z-10 mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-500 ring-4 ring-white" aria-hidden="true"></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <p class="truncate text-xs font-medium text-slate-900">{{ $payment->invoice->customer->name ?? '-' }}</p>
                                <span class="shrink-0 font-mono text-xs font-semibold tabular-nums text-emerald-700">+Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</span>
                            </div>
                            <p class="mt-1 truncate text-[11px] text-slate-400">
                                {{ $payment->method ?? '-' }} ·
                                <time datetime="{{ optional($payment->verified_at)->toIso8601String() }}" class="font-mono tabular-nums">{{ optional($payment->verified_at)->diffForHumans() }}</time>
                            </p>
                        </div>
                    </li>
                @empty
                    <li class="relative text-center text-xs text-slate-400">Belum ada pembayaran terverifikasi.</li>
                @endforelse
            </ol>
        </section>
    </div>
</x-app-layout>
