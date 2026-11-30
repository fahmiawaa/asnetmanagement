<x-app-layout>
    @php
        $qrisImagePath = config('payments.qris.image_path');
        $qrisImageExists = is_string($qrisImagePath) && is_file(public_path($qrisImagePath));
        $qrisExpired = $payment->qris_expires_at && now()->greaterThan($payment->qris_expires_at);
        $methodLabels = ['cash' => 'Tunai', 'bank_transfer' => 'Transfer Bank', 'e_wallet' => 'E-Wallet', 'qris' => 'QRIS'];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Verifikasi Pembayaran</h2>
                <p class="mt-1 text-[11px] text-slate-500">Periksa detail transaksi sebelum mengambil tindakan.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Kembali</a>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Detail Pembayaran</h2>
                </div>
                <div class="px-5 py-4">
                    <dl class="space-y-4">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</dt>
                            <dd class="text-right text-xs font-semibold text-slate-900">{{ $payment->invoice->customer->name ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">No. Faktur</dt>
                            <dd class="text-right font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $payment->invoice->invoice_number ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</dt>
                            <dd class="text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode Pembayaran</dt>
                            <dd class="text-right font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $methodLabels[$payment->method] ?? strtoupper($payment->method) }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('invoices.show', $payment->invoice) }}" class="mt-5 inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Lihat Invoice</a>
                </div>
            </section>

            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white">
                <div class="border-b border-slate-200 px-5 py-4">
                    @if ($payment->method === 'qris' && $qrisImageExists && !$qrisExpired)
                        <h2 class="text-sm font-semibold text-slate-900">Kode QRIS</h2>
                    @else
                        <h2 class="text-sm font-semibold text-slate-900">{{ $methodLabels[$payment->method] ?? 'Bukti Pembayaran' }}</h2>
                    @endif
                </div>
                <div class="px-5 py-5">
                    @if ($payment->method === 'qris' && $qrisImageExists && !$qrisExpired)
                        <img src="{{ asset($qrisImagePath) }}" class="mx-auto h-48 w-48 rounded-lg border border-slate-200 bg-white p-2" alt="QRIS {{ config('payments.qris.merchant_name', 'ASNet') }}">
                        <p class="mt-4 text-center text-xs text-slate-600">Scan untuk melakukan pembayaran</p>
                        <p class="mt-1 text-center font-mono text-[11px] tabular-nums text-slate-400">Aktif sampai {{ optional($payment->qris_expires_at)->format('d/m/Y H:i') }}</p>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center">
                            <img src="{{ asset('images/icons/payment.svg') }}" alt="" class="mx-auto h-6 w-6 opacity-60">
                            <p class="mt-3 text-xs font-semibold text-slate-900">{{ $payment->method === 'qris' && $qrisExpired ? 'QRIS Kedaluwarsa' : 'Pembayaran Manual' }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">Periksa bukti pembayaran sebelum melakukan verifikasi.</p>
                        </div>
                    @endif
                </div>
            </section>

            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Pratinjau Bukti Transfer</h2>
                </div>
                <div class="space-y-4 px-5 py-5">
                    @if ($payment->proof_path)
                        <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-[#026FAF] transition-colors duration-150 hover:bg-slate-50"><img src="{{ asset('images/icons/file.svg') }}" alt="" class="h-4 w-4 opacity-60"><span>Buka bukti pembayaran</span></a>
                    @else
                        <div class="flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-dashed border-slate-200 px-3 py-2 text-[11px] text-slate-400"><img src="{{ asset('images/icons/file.svg') }}" alt="" class="h-4 w-4 opacity-60"><span>Tidak ada bukti pembayaran</span></div>
                    @endif

                    <label class="block">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Verifikasi</span>
                        <select disabled class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700"><option>{{ $payment->status === 'pending' ? 'Menunggu' : ucfirst($payment->status) }}</option></select>
                    </label>

                    <label class="block">
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</span>
                        <textarea readonly placeholder="Tidak ada catatan" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 placeholder:text-slate-400">{{ $payment->notes }}</textarea>
                    </label>

                    @if ($payment->status === 'pending')
                        <div class="flex flex-wrap gap-2 border-t border-slate-200 pt-5">
                            <form action="{{ route('payments.verify', $payment) }}" method="POST">@csrf<button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-600 px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-emerald-700">Verifikasi Pembayaran</button></form>
                            <form action="{{ route('payments.reject', $payment) }}" method="POST">@csrf<button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-red-600 px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-red-700">Tolak Pembayaran</button></form>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
