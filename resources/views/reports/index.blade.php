<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Laporan Billing') }}</h2>
    </x-slot>

    <div class="space-y-6">
        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Laporan Billing ASNet</h2>
                <p class="mt-1 text-[11px] text-slate-500">Pilih rentang tanggal untuk melihat ringkasan tagihan.</p>
            </div>

            <div class="p-5 sm:p-6">
                <form method="GET" action="{{ route('reports.index') }}">
                    <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-3">
                        <div class="min-w-0">
                            <label for="start_date" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dari Tanggal</label>
                            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                        </div>
                        <div class="min-w-0">
                            <label for="end_date" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sampai Tanggal</label>
                            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Tampilkan Laporan</button>
                            <a href="{{ route('reports.export-csv', [
                                    'start_date' => $startDate,
                                    'end_date' => $endDate,
                                ]) }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Export CSV</a>
                        </div>
                    </div>

                    @error('start_date')
                        <p class="mt-2 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror

                    @error('end_date')
                        <p class="mt-2 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </form>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Invoice</p>
                        <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-slate-900">{{ $summary['totalInvoices'] }}</p>
                    </div>
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice Paid</p>
                        <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-emerald-700">{{ $summary['paidInvoices'] }}</p>
                    </div>
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice Unpaid</p>
                        <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-amber-600">{{ $summary['unpaidInvoices'] }}</p>
                    </div>
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice Overdue</p>
                        <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-red-600">{{ $summary['overdueInvoices'] }}</p>
                    </div>
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice Cancelled</p>
                        <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-slate-500">{{ $summary['cancelledInvoices'] }}</p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah Payment Terverifikasi</p>
                        <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-emerald-700">{{ $summary['verifiedPayments'] }}</p>
                    </div>
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Pembayaran Terverifikasi</p>
                        <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-slate-900">Rp {{ number_format((float) $summary['totalPaymentAmount'], 0, ',', '.') }}</p>
                    </div>
                </div>

                <h2 class="mt-8 text-sm font-semibold text-slate-900">Daftar Invoice Periode Terpilih</h2>

                @if ($invoices->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-slate-200 px-4 py-6 text-center">
                        <p class="text-xs text-slate-500">Tidak ada invoice pada periode yang dipilih.</p>
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full min-w-[720px] border-collapse text-left">
                            <thead class="bg-slate-100/80">
                                <tr>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($invoices as $invoice)
                                    <tr class="transition-colors duration-150 hover:bg-slate-50">
                                        <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-700">{{ $invoice->invoice_number }}</td>
                                        <td class="px-4 py-2.5 text-xs font-medium text-slate-900">{{ $invoice->customer->name ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->format('d-m-Y') ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                        <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $invoice->status === 'paid' ? 'bg-emerald-600 text-white' : ($invoice->status === 'overdue' ? 'bg-red-600 text-white' : ($invoice->status === 'unpaid' ? 'bg-amber-600 text-white' : 'bg-slate-500 text-white')) }}">{{ $invoice->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $invoices->links() }}</div>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>