<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">
            {{ __('Detail Invoice') }}
        </h2>
    </x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-mono text-[11px] font-medium text-slate-400">Beranda / Invoice / Detail Invoice</p>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h2 class="font-mono text-xl font-semibold tabular-nums tracking-tight text-slate-900">{{ $invoice->invoice_number }}</h2>
                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $invoice->status === 'paid' ? 'bg-emerald-600' : ($invoice->status === 'overdue' ? 'bg-red-600' : 'bg-slate-600') }}">{{ ucfirst($invoice->status) }}</span>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('invoices.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Kembali</a>
            @if (in_array($invoice->status, ['unpaid', 'overdue']))
                <form action="{{ route('invoices.cancel', $invoice) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan invoice ini?')">
                    @csrf
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-red-600 px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-red-700">Batalkan Invoice</button>
                </form>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700" role="status">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-semibold text-slate-900">Data Invoice</h2>
            <dl class="mt-4 space-y-3 text-xs">
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Nomor Invoice</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->invoice_number }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Periode</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ optional($invoice->period_start)->format('d-m-Y') ?? '-' }} sampai {{ optional($invoice->period_end)->format('d-m-Y') ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Jatuh Tempo</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ optional($invoice->due_date)->format('d-m-Y') ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Dibayar Pada</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ optional($invoice->paid_at)->format('d-m-Y H:i') ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4 border-t border-slate-200 pt-3"><dt class="text-slate-500">Total</dt><dd class="text-right font-mono text-base font-bold tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</dd></div>
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-semibold text-slate-900">Data Pelanggan</h2>
            <dl class="mt-4 space-y-3 text-xs">
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Kode Pelanggan</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer?->customer_code ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Nama</dt><dd class="text-right font-medium text-slate-900">{{ $invoice->customer?->name ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Nomor WhatsApp</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer?->whatsapp_number ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Paket Internet</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer?->internetPackage?->name ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">IP Address</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer?->pppoeAccount?->remote_address ?? '-' }}</dd></div>
                <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Kecepatan</dt><dd class="text-right font-mono tabular-nums text-slate-900">{{ $invoice->customer?->internetPackage?->download_speed ?? '-' }}</dd></div>
            </dl>
        </section>
    </div>

    <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="text-sm font-semibold text-slate-900">Catatan Invoice</h2>
        <p class="mt-3 text-xs leading-relaxed text-slate-600">{{ $invoice->notes ?? 'Tidak ada catatan.' }}</p>
    </section>

    <section class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Riwayat Pembayaran</h2>
        </div>
        @if ($invoice->payments->isEmpty())
            <p class="px-5 py-6 text-xs text-slate-400">Belum ada pembayaran untuk invoice ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nominal</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Diverifikasi Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($invoice->payments as $payment)
                            <tr class="hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($payment->payment_date)->format('d-m-Y') ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $payment->method }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $payment->status === 'verified' ? 'bg-emerald-600' : 'bg-amber-600' }}">{{ ucfirst($payment->status) }}</span></td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $payment->verifier?->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-app-layout>
