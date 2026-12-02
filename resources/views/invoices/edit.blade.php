<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Edit Invoice') }}</h2>
    </x-slot>

    <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-mono text-sm font-semibold tabular-nums text-slate-900">Edit {{ $invoice->invoice_number }}</h2>
            <p class="mt-1 text-[11px] text-slate-500">Pelanggan: {{ $invoice->customer?->name ?? '-' }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Status invoice: {{ $invoice->status }}</p>
        </div>

        <div class="p-5 sm:p-6">
            @if ($invoice->status === 'paid')
                <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-[11px] text-amber-800">
                    Invoice yang sudah paid sebaiknya tidak diubah agar riwayat pembayaran tetap konsisten.
                </div>
            @endif

            <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div class="min-w-0">
                        <label for="period_start" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Periode Mulai</label>
                        <input type="date" name="period_start" id="period_start" value="{{ old('period_start', optional($invoice->period_start)->format('Y-m-d')) }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        @error('period_start') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="min-w-0">
                        <label for="period_end" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Periode Selesai</label>
                        <input type="date" name="period_end" id="period_end" value="{{ old('period_end', optional($invoice->period_end)->format('Y-m-d')) }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        @error('period_end') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="min-w-0">
                        <label for="due_date" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal Jatuh Tempo</label>
                        <input type="date" name="due_date" id="due_date" value="{{ old('due_date', optional($invoice->due_date)->format('Y-m-d')) }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        @error('due_date') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="min-w-0">
                        <label for="total_amount" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</label>
                        <input type="number" name="total_amount" id="total_amount" value="{{ old('total_amount', $invoice->total_amount) }}" min="0" step="0.01" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        @error('total_amount') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="min-w-0 md:col-span-2">
                        <label for="notes" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</label>
                        <textarea name="notes" id="notes" rows="4" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">{{ old('notes', $invoice->notes) }}</textarea>
                        @error('notes') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-200 pt-5">
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Perubahan</button>
                    <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>