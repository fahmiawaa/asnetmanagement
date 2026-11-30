<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-slate-900">
            {{ __('Pembayaran Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Riwayat pengajuan pembayaran</p>
                        <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Pembayaran Saya</h3>
                    </div>
                    <a href="{{ route('customer.payments.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-center text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                        Bayar Invoice
                    </a>
                </div>

                @if ($payments->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-500">
                        Belum ada pengajuan pembayaran.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px] border-collapse text-left">
                            <thead class="bg-slate-100/80">
                                <tr>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nominal</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($payments as $payment)
                                    <tr class="transition-colors duration-150 hover:bg-slate-50">
                                        <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-900">{{ $payment->invoice->invoice_number ?? '-' }}</td>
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

                    <div class="mt-6">
                        {{ $payments->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>