<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-slate-900">
            {{ __('Detail Pembayaran Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Pembayaran untuk invoice</p>
                        <h3 class="mt-1 font-mono text-2xl font-bold tabular-nums tracking-tight text-slate-900">{{ $payment->invoice->invoice_number ?? '-' }}</h3>
                    </div>
                    <a href="{{ route('customer.payments.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-center text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">
                        Kembali
                    </a>
                </div>

                <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 p-4">
                        <h4 class="mb-3 font-semibold text-slate-900">Informasi pembayaran</h4>
                        <div class="space-y-2 text-sm text-slate-700">
                            <p><strong>Tanggal:</strong> <span class="font-mono tabular-nums">{{ optional($payment->payment_date)->format('d-m-Y') ?? '-' }}</span></p>
                            <p><strong>Nominal:</strong> <span class="font-mono tabular-nums">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</span></p>
                            <p><strong>Metode:</strong> {{ match ($payment->method) {
                                'bank_transfer' => 'Transfer Bank',
                                'e_wallet' => 'E-Wallet',
                                'qris' => 'QRIS',
                                default => ucfirst($payment->method),
                            } }}</p>
                            <p><strong>Status:</strong> <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $payment->status === 'verified' ? 'bg-emerald-600 text-white' : ($payment->status === 'rejected' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ ucfirst($payment->status) }}</span></p>
                            <p><strong>Diproses:</strong> <span class="font-mono tabular-nums">{{ optional($payment->verified_at)->format('d-m-Y H:i') ?? 'Menunggu verifikasi pengelola' }}</span></p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 p-4">
                        <h4 class="mb-3 font-semibold text-slate-900">Informasi invoice</h4>
                        <div class="space-y-2 text-sm text-slate-700">
                            <p><strong>Nomor:</strong> <span class="font-mono tabular-nums">{{ $payment->invoice->invoice_number ?? '-' }}</span></p>
                            <p><strong>Jatuh tempo:</strong> <span class="font-mono tabular-nums">{{ optional($payment->invoice->due_date)->format('d-m-Y') ?? '-' }}</span></p>
                            <p><strong>Status invoice:</strong> <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ ($payment->invoice->status ?? '') === 'paid' ? 'bg-emerald-600 text-white' : (($payment->invoice->status ?? '') === 'overdue' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ ucfirst($payment->invoice->status ?? '-') }}</span></p>
                            @if ($payment->proof_path)
                                <p><a href="{{ route('customer.payments.proof', $payment) }}" target="_blank" class="inline-flex min-h-[44px] items-center text-xs font-medium text-[#026FAF] hover:underline">Lihat bukti pembayaran</a></p>
                            @else
                                <p class="text-slate-500">Belum ada bukti pembayaran.</p>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($payment->method === 'qris')
                    @php
                        $qrisImagePath = config('payments.qris.image_path');
                        $qrisImageExists = is_string($qrisImagePath) && is_file(public_path($qrisImagePath));
                        $qrisExpired = $payment->qris_expires_at && now()->greaterThan($payment->qris_expires_at);
                    @endphp
                    <div class="mb-8 rounded-xl border border-slate-200 p-5 text-center">
                        <h4 class="mb-2 text-lg font-semibold text-slate-900">
                            QRIS {{ $qrisExpired ? 'kedaluwarsa' : 'aktif' }}
                        </h4>
                        <p class="mb-4 text-sm text-slate-600">
                            Referensi: <span class="font-mono tabular-nums">{{ $payment->qris_reference ?? '-' }}</span> · aktif sampai <span class="font-mono tabular-nums">{{ optional($payment->qris_expires_at)->format('d-m-Y H:i') ?? '-' }}</span>
                        </p>
                        @if ($qrisImageExists && !$qrisExpired)
                            <img src="{{ asset($qrisImagePath) }}" alt="QRIS {{ config('payments.qris.merchant_name', 'ASNet') }}" style="display:block;width:260px;height:260px;object-fit:contain;margin:0 auto 14px;">
                            <p class="text-sm text-slate-500">Setelah membayar, unggah bukti atau pastikan bukti sudah dikirim untuk diverifikasi pengelola.</p>
                        @elseif ($qrisExpired)
                            <p class="text-sm text-red-600">Sesi QRIS ini sudah kedaluwarsa. Hubungi pengelola untuk membuat pengajuan baru.</p>
                        @else
                            <p class="text-sm text-red-600">Gambar QRIS merchant belum tersedia.</p>
                        @endif
                    </div>
                @endif

                @if ($payment->notes)
                    <div class="rounded-xl border border-slate-200 p-4">
                        <h4 class="mb-2 font-semibold text-slate-900">Catatan</h4>
                        <p class="whitespace-pre-line text-sm text-slate-700">{{ $payment->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>