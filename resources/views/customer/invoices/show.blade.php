<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-slate-900">
            {{ __('Detail Invoice') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Invoice pelanggan</p>
                        <h3 class="mt-1 font-mono text-2xl font-bold tabular-nums tracking-tight text-slate-900">{{ $invoice->invoice_number }}</h3>
                    </div>
                    <a href="{{ route('customer.invoices.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-center text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">
                        Kembali
                    </a>
                </div>

                <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 p-4">
                        <h4 class="mb-3 font-semibold text-slate-900">Informasi tagihan</h4>
                        <div class="space-y-2 text-sm text-slate-700">
                            <p><strong>Pelanggan:</strong> {{ $customer->name }}</p>
                            <p><strong>Paket:</strong> {{ $invoice->customer->internetPackage->name ?? 'Belum ditentukan' }}</p>
                            <p><strong>Periode:</strong> <span class="font-mono tabular-nums">{{ optional($invoice->period_start)->format('d-m-Y') ?? '-' }}</span> s/d <span class="font-mono tabular-nums">{{ optional($invoice->period_end)->format('d-m-Y') ?? '-' }}</span></p>
                            <p><strong>Jatuh tempo:</strong> <span class="font-mono tabular-nums">{{ optional($invoice->due_date)->format('d-m-Y') ?? '-' }}</span></p>
                            <p><strong>Status:</strong> <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $invoice->status === 'paid' ? 'bg-emerald-600 text-white' : ($invoice->status === 'overdue' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ ucfirst($invoice->status) }}</span></p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total invoice</p>
                        <p class="mt-2 font-mono text-3xl font-bold tabular-nums tracking-tight text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</p>

                        @php
                            $hasPendingPayment = $invoice->payments->contains('status', 'pending');
                        @endphp

                        @if (in_array($invoice->status, ['unpaid', 'overdue'], true) && !$hasPendingPayment)
                            <a href="{{ route('customer.payments.create', ['invoice_id' => $invoice->id]) }}" class="mt-5 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                                Ajukan Pembayaran
                            </a>
                        @elseif ($hasPendingPayment)
                            <p class="mt-5 text-sm text-amber-600">Pembayaran Anda sedang menunggu verifikasi.</p>
                        @endif
                    </div>
                </div>

                <div>
                    <h4 class="mb-3 text-lg font-semibold text-slate-900">Riwayat pembayaran invoice</h4>
                    @if ($invoice->payments->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada pembayaran.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[640px] border-collapse text-left">
                                <thead class="bg-slate-100/80">
                                    <tr>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nominal</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($invoice->payments as $payment)
                                        <tr class="transition-colors duration-150 hover:bg-slate-50">
                                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($payment->payment_date)->format('d-m-Y') ?? '-' }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ match ($payment->method) {
                                                'bank_transfer' => 'Transfer Bank',
                                                'e_wallet' => 'E-Wallet',
                                                'qris' => 'QRIS',
                                                default => ucfirst($payment->method),
                                            } }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5">
                                                <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $payment->status === 'verified' ? 'bg-emerald-600 text-white' : ($payment->status === 'rejected' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ ucfirst($payment->status) }}</span>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-2.5">
                                                <a href="{{ route('customer.payments.show', $payment) }}" class="inline-flex min-h-[44px] items-center text-xs font-medium text-[#026FAF] hover:underline">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>