<x-app-layout>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Manajemen Invoice</h1>
            <p class="mt-1 text-[13px] text-slate-500">Pantau tagihan, jatuh tempo, dan status pembayaran.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]"><span aria-hidden="true">+</span> Buat Invoice</a>
    </div>

    <section class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan tagihan">
        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-slate-900">Rp {{ number_format((float) $invoiceStats['total'], 0, ',', '.') }}</p>
        </article>
        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Lunas</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-emerald-600">Rp {{ number_format((float) $invoiceStats['paid'], 0, ',', '.') }}</p>
        </article>
        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Belum Bayar</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-amber-600">Rp {{ number_format((float) $invoiceStats['unpaid'], 0, ',', '.') }}</p>
        </article>
        <article class="asnet-card p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Terlambat</p>
            <p class="mt-3 font-mono text-2xl font-bold tabular-nums tracking-tight text-red-600">Rp {{ number_format((float) $invoiceStats['overdue'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="asnet-card overflow-hidden">
        <form method="GET" action="{{ route('invoices.index') }}" class="asnet-filter flex flex-col gap-3 border-b border-slate-200 p-4 lg:flex-row lg:items-center">
            <label class="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]">
                <img src="{{ asset('images/icons/search.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt="">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nomor invoice, pelanggan..." aria-label="Cari invoice" class="h-10 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
            </label>
            <label class="flex shrink-0 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3">
                <img src="{{ asset('images/icons/calendar.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt="">
                <input type="date" name="due_from" value="{{ $dueFrom }}" aria-label="Jatuh tempo dari" class="h-10 w-28 min-w-0 bg-transparent font-mono text-[11px] tabular-nums text-slate-700 outline-none">
                <span class="text-xs text-slate-400">–</span>
                <input type="date" name="due_to" value="{{ $dueTo }}" aria-label="Jatuh tempo sampai" class="h-10 w-28 min-w-0 bg-transparent font-mono text-[11px] tabular-nums text-slate-700 outline-none">
            </label>
            <select name="status" aria-label="Filter status" class="h-10 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 lg:w-40">
                <option value="">Semua Status</option>
                <option value="paid" @selected($status === 'paid')>Lunas</option>
                <option value="unpaid" @selected($status === 'unpaid')>Belum Bayar</option>
                <option value="overdue" @selected($status === 'overdue')>Terlambat</option>
                <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
            </select>
            <button type="submit" class="inline-flex h-10 shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="asnet-table min-w-[860px]">
                <thead class="bg-slate-100">
                    <tr>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nomor Invoice</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Periode Tagihan</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                        <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($invoices as $invoice)
                        @php
                            $statusLabel = match ($invoice->status) {
                                'paid' => 'Lunas',
                                'unpaid' => 'Belum Bayar',
                                'overdue' => 'Terlambat',
                                'cancelled' => 'Dibatalkan',
                                default => $invoice->status,
                            };
                            $statusTone = match ($invoice->status) {
                                'paid' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'unpaid' => 'border-amber-200 bg-amber-50 text-amber-700',
                                'overdue' => 'border-red-200 bg-red-50 text-red-700',
                                default => 'border-slate-200 bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $invoice->invoice_number }}</td>
                            <td class="px-4 py-2.5 font-medium text-slate-900">{{ $invoice->customer->name ?? '-' }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->period_start)->format('M Y') }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->format('d/m/Y') }}</td>
                            <td class="px-4 py-2.5 text-right font-mono text-xs font-medium tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-2.5"><span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $statusTone }}">{{ $statusLabel }}</span></td>
                            <td class="px-4 py-2.5 text-right"><a href="{{ route('invoices.show', $invoice) }}" class="inline-flex min-h-9 items-center rounded-md px-2 text-sm font-semibold text-[#026FAF] transition-colors duration-150 hover:bg-sky-50" aria-label="Detail invoice">•••</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data invoice.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="asnet-table-footer flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $invoices->firstItem() ?? 0 }}-{{ $invoices->lastItem() ?? 0 }} dari {{ $invoices->total() }} data</p>
            <div class="min-w-0">{{ $invoices->links() }}</div>
        </div>
    </section>
</x-app-layout>
