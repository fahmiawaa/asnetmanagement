<x-app-layout>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-sky-500">Keuangan</p>
            <h2 class="mt-2 text-xl font-semibold tracking-tight text-slate-900">Manajemen Invoice</h2>
            <p class="mt-1 text-[13px] text-slate-500">Pantau tagihan, jatuh tempo, dan status pembayaran.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">+ Buat Invoice</a>
    </div>

    <section class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan tagihan">
        <article class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</p>
            <p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">Rp {{ number_format((float) $invoiceStats['total'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Lunas</p>
            <p class="mt-2 font-mono text-xl font-bold tabular-nums text-emerald-700">Rp {{ number_format((float) $invoiceStats['paid'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Belum Bayar</p>
            <p class="mt-2 font-mono text-xl font-bold tabular-nums text-amber-600">Rp {{ number_format((float) $invoiceStats['unpaid'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Terlambat</p>
            <p class="mt-2 font-mono text-xl font-bold tabular-nums text-red-600">Rp {{ number_format((float) $invoiceStats['overdue'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
        <div class="flex flex-wrap gap-2" aria-label="Filter status invoice">
            <a href="{{ route('invoices.index', array_filter(['q' => $search, 'due_from' => $dueFrom, 'due_to' => $dueTo], fn ($part) => $part !== null && $part !== '')) }}" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-[11px] font-semibold transition-colors duration-150 {{ $status === '' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
            @foreach (['paid' => 'Lunas', 'unpaid' => 'Belum Bayar', 'overdue' => 'Terlambat', 'cancelled' => 'Dibatalkan'] as $value => $label)
                <a href="{{ route('invoices.index', array_filter(['q' => $search, 'due_from' => $dueFrom, 'due_to' => $dueTo, 'status' => $value], fn ($part) => $part !== null && $part !== '')) }}" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-[11px] font-semibold transition-colors duration-150 {{ $status === $value ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">{{ $label }}</a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('invoices.index') }}" class="mt-4 flex flex-col gap-3 border-t border-slate-200 pt-4 lg:flex-row lg:items-center">
            <label class="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]">
                <img src="{{ asset('images/icons/search.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt="">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nomor invoice, pelanggan..." aria-label="Cari invoice" class="h-11 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
            </label>
            <label class="flex shrink-0 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3">
                <img src="{{ asset('images/icons/calendar.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt="">
                <input type="date" name="due_from" value="{{ $dueFrom }}" aria-label="Jatuh tempo dari" class="h-11 w-28 min-w-0 bg-transparent font-mono text-[11px] tabular-nums text-slate-700 outline-none">
                <span class="text-xs text-slate-400">sampai</span>
                <input type="date" name="due_to" value="{{ $dueTo }}" aria-label="Jatuh tempo sampai" class="h-11 w-28 min-w-0 bg-transparent font-mono text-[11px] tabular-nums text-slate-700 outline-none">
            </label>
            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Terapkan Filter</button>
        </form>
    </section>

    <section class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left">
                <thead class="bg-slate-100/80">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">No. Invoice</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Periode</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($invoices as $invoice)
                        @php
                            $statusLabel = match ($invoice->status ?? '') {
                                'paid' => 'Lunas',
                                'unpaid' => 'Belum Bayar',
                                'overdue' => 'Terlambat',
                                'cancelled' => 'Dibatalkan',
                                default => $invoice->status ?? '-',
                            };
                            $statusTone = match ($invoice->status ?? '') {
                                'paid' => 'bg-emerald-600',
                                'unpaid' => 'bg-amber-600',
                                'overdue' => 'bg-red-600',
                                default => 'bg-slate-600',
                            };
                        @endphp
                        <tr class="transition-colors duration-150 hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $invoice->invoice_number }}</td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-slate-100 text-[11px] font-semibold text-slate-700">{{ strtoupper(substr($invoice->customer?->name ?? '-', 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <a href="{{ route('invoices.show', $invoice) }}" class="block min-h-[44px] truncate text-xs font-semibold leading-[44px] text-slate-900 hover:text-[#026FAF]">{{ $invoice->customer?->name ?? '-' }}</a>
                                        <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $invoice->customer?->internetPackage?->name ?? 'Paket belum ditentukan' }} <span class="font-mono tabular-nums">IP {{ $invoice->customer?->pppoeAccount?->remote_address ?? '-' }}</span></p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $invoice->period_start?->format('M Y') }}</td>
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $invoice->due_date?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $statusTone }}">{{ $statusLabel }}</span></td>
                            <td class="whitespace-nowrap px-4 py-2.5 text-right"><a href="{{ route('invoices.show', $invoice) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data invoice.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $invoices->firstItem() ?? 0 }}-{{ $invoices->lastItem() ?? 0 }} dari {{ $invoices->total() }} data</p>
            <div class="min-w-0">{{ $invoices->links() }}</div>
        </div>
    </section>
</x-app-layout>
