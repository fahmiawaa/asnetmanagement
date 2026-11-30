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

    <div class="dashboard-hero">
        <div>
            <h1>Ringkasan Billing WiFi</h1>
            <p>Pendapatan, status pelanggan, dan tagihan yang perlu ditindaklanjuti.</p>
        </div>
        <div class="dashboard-actions">
            <a href="{{ route('customers.create') }}" class="dashboard-action primary"><img src="{{ asset('images/icons/plus.svg') }}" alt=""> Pelanggan baru</a>
            <a href="{{ route('invoices.create') }}" class="dashboard-action"><img src="{{ asset('images/icons/plus.svg') }}" alt=""> Buat invoice</a>
        </div>
    </div>

    <section class="billing-summary" aria-label="Ringkasan billing WiFi">
        <div class="billing-summary-revenue">
            <span class="billing-summary-label">Pendapatan Bulan Ini</span>
            <strong class="billing-summary-amount">Rp {{ number_format($currentRevenue, 0, ',', '.') }}</strong>
            <span class="billing-summary-note">Pembayaran terverifikasi</span>
        </div>
        <div class="billing-summary-customers">
            <span class="billing-summary-label">Status Pelanggan</span>
            <div class="billing-count"><span>Aktif</span><strong>{{ number_format($stats['activeCustomers']) }}</strong></div>
            <div class="billing-count is-isolated"><span>Terisolir</span><strong>{{ number_format($stats['isolatedCustomers']) }}</strong></div>
            <div class="billing-count"><span>Total</span><strong>{{ number_format($stats['totalCustomers']) }}</strong></div>
        </div>
        <div class="billing-trend">
            <span class="billing-summary-label">Pendapatan 7 bulan terakhir</span>
            <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" preserveAspectRatio="none" role="img" aria-label="Grafik pendapatan terverifikasi tujuh bulan terakhir">
                <polyline points="{{ $chartPoints }}" fill="none" style="stroke:var(--blue)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
            </svg>
            <div class="billing-trend-axis" aria-hidden="true">@foreach ($revenueByMonth as $month)<span>{{ $month['label'] }}</span>@endforeach</div>
        </div>
    </section>

    <section class="dashboard-panel billing-overdue-panel" aria-labelledby="billing-overdue-heading">
        <div class="panel-heading billing-overdue-heading">
            <div>
                <h2 id="billing-overdue-heading">Tagihan Jatuh Tempo</h2>
                <p>{{ number_format($stats['overdueInvoices']) }} terlambat, {{ number_format($stats['unpaidInvoices']) }} belum bayar. Total Rp {{ number_format((float) $stats['pendingPaymentAmount'], 0, ',', '.') }}.</p>
            </div>
            <a href="{{ route('customers.index') }}">Lihat pelanggan</a>
        </div>

        <div class="billing-overdue-table-wrap table-scroll">
            <table class="billing-overdue-table">
                <thead><tr><th>Pelanggan</th><th>No. Invoice</th><th>Jatuh Tempo</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($priorityCustomers as $customer)
                        @foreach ($customer->invoices as $invoice)
                            <tr>
                                <td><strong>{{ $customer->name }}</strong><small>{{ $customer->internetPackage->name ?? 'Paket belum ditentukan' }}</small></td>
                                <td class="billing-due">{{ $invoice->invoice_number }}</td>
                                <td class="billing-due">{{ optional($invoice->due_date)->translatedFormat('d M Y') }}</td>
                                <td class="billing-amount">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                <td><span class="status-badge status-{{ $invoice->status }}">{{ $invoice->status === 'overdue' ? 'Terlambat' : 'Belum Bayar' }}</span></td>
                                <td><a href="{{ route('customers.show', $customer) }}">Lihat pelanggan</a></td>
                            </tr>
                        @endforeach
                        @if ($customer->invoices->isEmpty())
                            <tr><td colspan="6" class="empty-table">Tidak ada tagihan untuk {{ $customer->name }}.</td></tr>
                        @endif
                    @empty
                        <tr><td colspan="6" class="empty-table">Tidak ada tagihan jatuh tempo saat ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="billing-mobile-list">
            @forelse ($priorityCustomers as $customer)
                @foreach ($customer->invoices as $invoice)
                    <article class="billing-mobile-card">
                        <div class="billing-mobile-card-head">
                            <strong>{{ $customer->name }}</strong>
                            <span class="status-badge status-{{ $invoice->status }}">{{ $invoice->status === 'overdue' ? 'Terlambat' : 'Belum Bayar' }}</span>
                        </div>
                        <strong class="billing-amount">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</strong>
                        <dl>
                            <dt>Invoice</dt><dd class="billing-due">{{ $invoice->invoice_number }}</dd>
                            <dt>Jatuh tempo</dt><dd class="billing-due">{{ optional($invoice->due_date)->translatedFormat('d M Y') }}</dd>
                            <dt>Paket</dt><dd>{{ $customer->internetPackage->name ?? 'Belum ditentukan' }}</dd>
                        </dl>
                        <a href="{{ route('customers.show', $customer) }}">Lihat pelanggan</a>
                    </article>
                @endforeach
                @if ($customer->invoices->isEmpty())
                    <p class="empty-inline">Tidak ada tagihan untuk {{ $customer->name }}.</p>
                @endif
            @empty
                <p class="empty-inline">Tidak ada tagihan jatuh tempo saat ini.</p>
            @endforelse
        </div>
    </section>

    <section class="billing-recent" aria-labelledby="billing-recent-heading">
        <h2 id="billing-recent-heading">Pembayaran terverifikasi terbaru</h2>
        <ul>
            @forelse ($recentPayments as $payment)
                <li>
                    <span>{{ $payment->invoice->customer->name ?? '-' }}</span>
                    <span class="billing-amount">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</span>
                    <time datetime="{{ optional($payment->verified_at)->toIso8601String() }}">{{ optional($payment->verified_at)->diffForHumans() }}</time>
                </li>
            @empty
                <li>Belum ada pembayaran terverifikasi.</li>
            @endforelse
        </ul>
    </section>
</x-app-layout>
