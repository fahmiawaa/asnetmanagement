<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900">{{ __('Tambah Pembayaran') }}</h2>
    </x-slot>

    <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Pembayaran</h2>
            <p class="mt-1 text-[11px] text-slate-500">Catat pembayaran baru untuk verifikasi.</p>
        </div>

        <form method="POST" action="{{ route('payments.store') }}" enctype="multipart/form-data" class="p-5 sm:p-6">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="min-w-0">
                    <label for="invoice_id" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</label>
                    <select name="invoice_id" id="invoice_id" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        <option value="">Pilih Invoice</option>
                        @foreach ($invoices as $invoice)
                            <option value="{{ $invoice->id }}" @selected(old('invoice_id') == $invoice->id)>
                                {{ $invoice->invoice_number }} - {{ $invoice->customer->name ?? '-' }} - Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('invoice_id')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="min-w-0">
                    <label for="payment_date" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                    @error('payment_date')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="min-w-0">
                    <label for="amount" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nominal Pembayaran</label>
                    <input type="number" name="amount" id="amount" value="{{ old('amount') }}" min="0.01" step="0.01" placeholder="Contoh: 100000" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-sm tabular-nums text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]" required>
                    @error('amount')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="min-w-0">
                    <label for="method" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode Pembayaran</label>
                    <select name="method" id="method" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" required>
                        <option value="">Pilih Metode</option>
                        <option value="cash" @selected(old('method') === 'cash')>Tunai</option>
                        <option value="bank_transfer" @selected(old('method') === 'bank_transfer')>Transfer Bank</option>
                        <option value="e_wallet" @selected(old('method') === 'e_wallet')>E-Wallet</option>
                        <option value="qris" @selected(old('method') === 'qris')>QRIS (aktif 24 jam)</option>
                    </select>
                    <p class="mt-1 text-[11px] text-slate-500">QRIS menggunakan QRIS statis merchant dan memiliki jendela pembayaran 24 jam sejak permintaan dibuat.</p>
                    @error('method')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="min-w-0">
                    <label for="proof_path" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Bukti Pembayaran</label>
                    <input type="file" name="proof_path" id="proof_path" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                    <p class="mt-1 text-[11px] text-slate-500">Format yang diperbolehkan: JPG, PNG, atau PDF.</p>
                    @error('proof_path')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="min-w-0">
                    <label for="notes" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</label>
                    <textarea name="notes" id="notes" rows="3" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <input type="hidden" name="status" value="pending">

            <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-200 pt-5">
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Pembayaran</button>
                <a href="{{ route('payments.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </section>
</x-app-layout>