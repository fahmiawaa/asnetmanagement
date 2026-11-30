<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Tambah Invoice') }}</h2>
    </x-slot>

    <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Invoice</h2>
            <p class="mt-1 text-[11px] text-slate-500">Buat tagihan baru untuk pelanggan.</p>
        </div>

        <form method="POST" action="{{ route('invoices.store') }}" class="p-5 sm:p-6">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="min-w-0">
                    <label for="customer_id" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</label>
                    <select name="customer_id" id="customer_id" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->customer_code }} - {{ $customer->name }}
                                @if ($customer->internetPackage)
                                    - {{ $customer->internetPackage->name }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="period_start" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Periode Mulai</label>
                    <input type="date" name="period_start" id="period_start" value="{{ old('period_start') }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                    @error('period_start') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="period_end" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Periode Selesai</label>
                    <input type="date" name="period_end" id="period_end" value="{{ old('period_end') }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                    @error('period_end') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="due_date" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal Jatuh Tempo</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                    @error('due_date') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="total_amount" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</label>
                    <input type="number" name="total_amount" id="total_amount" value="{{ old('total_amount') }}" min="0" step="0.01" placeholder="Contoh: 100000" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
                    @error('total_amount') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="min-w-0">
                    <label for="notes" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</label>
                    <textarea name="notes" id="notes" rows="3" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">{{ old('notes') }}</textarea>
                    @error('notes') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <input type="hidden" name="status" value="unpaid">

            <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-200 pt-5">
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Invoice</button>
                <a href="{{ route('invoices.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </section>
</x-app-layout>