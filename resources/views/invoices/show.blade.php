<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Invoice') }}
        </h2>
    </x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-medium text-slate-400">Beranda / Invoice / Detail Invoice</p>
            <h1 class="mt-1 font-mono text-xl font-semibold tabular-nums tracking-tight text-slate-900">{{ $invoice->invoice_number }}</h1>
            <p class="mt-1 text-[13px] text-slate-500">Detail tagihan pelanggan</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('invoices.index') }}" class="asnet-btn asnet-btn-secondary">Kembali</a>
            @if (in_array($invoice->status, ['unpaid', 'overdue']))
                <form action="{{ route('invoices.cancel', $invoice) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan invoice ini?')">
                    @csrf
                    <button type="submit" class="asnet-btn border border-red-200 bg-red-50 text-red-700 hover:bg-red-100">Batalkan Invoice</button>
                </form>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700" role="status">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <section class="asnet-card p-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-slate-900">Informasi Invoice</h2>
                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $invoice->status === 'paid' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : ($invoice->status === 'overdue' ? 'border-red-200 bg-red-50 text-red-700' : 'border-slate-200 bg-slate-100 text-slate-600') }}">{{ ucfirst($invoice->status) }}</span>
            </div>
            <dl class="mt-4 space-y-3 text-xs">
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Nomor Invoice</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->invoice_number }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Periode</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ optional($invoice->period_start)->format('d-m-Y') ?? '-' }} sampai {{ optional($invoice->period_end)->format('d-m-Y') ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Jatuh Tempo</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ optional($invoice->due_date)->format('d-m-Y') ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Dibayar Pada</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ optional($invoice->paid_at)->format('d-m-Y H:i') ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4 border-t border-slate-200 pt-3"><dt class="text-slate-500">Total</dt><dd class="text-right font-mono text-base font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</dd></div>
            </dl>
        </section>

        <section class="asnet-card p-5">
            <h2 class="text-sm font-semibold text-slate-900">Informasi Pelanggan</h2>
            <dl class="mt-4 space-y-3 text-xs">
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Kode Pelanggan</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer->customer_code ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Nama</dt><dd class="text-right font-medium text-slate-900">{{ $invoice->customer->name ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Nomor WhatsApp</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer->whatsapp_number ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Paket Internet</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer->internetPackage->name ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Kecepatan</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer->internetPackage->download_speed ?? '-' }}</dd></div>
            </dl>
        </section>
    </div>

    <section class="asnet-card mt-4 p-5">
        <h2 class="text-sm font-semibold text-slate-900">Catatan Invoice</h2>
        <p class="mt-3 text-xs leading-relaxed text-slate-600">{{ $invoice->notes ?? 'Tidak ada catatan.' }}</p>
    </section>

    <section class="asnet-card mt-4 overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Riwayat Pembayaran</h2>
        </div>
        @if ($invoice->payments->isEmpty())
            <p class="px-5 py-6 text-xs text-slate-400">Belum ada pembayaran untuk invoice ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="asnet-table min-w-[720px]">
                    <thead class="bg-slate-100">
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nominal</th>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Diverifikasi Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($invoice->payments as $payment)
                            <tr>
                                <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($payment->payment_date)->format('d-m-Y') ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-right font-mono text-xs font-medium tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $payment->method }}</td>
                                <td class="px-4 py-2.5"><span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $payment->status === 'verified' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">{{ ucfirst($payment->status) }}</span></td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $payment->verifier->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-app-layout>
