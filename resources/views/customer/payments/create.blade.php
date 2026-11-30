<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-slate-900">
            {{ __('Ajukan Pembayaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <div class="mb-6">
                    <p class="text-sm text-slate-500">Pembayaran aman untuk akun {{ $customer->name }}</p>
                    <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Ajukan pembayaran invoice</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Nominal diambil otomatis dari invoice dan tidak dapat diubah oleh pelanggan.
                    </p>
                </div>

                @if ($invoices->isEmpty())
                    <div class="rounded-xl border border-slate-200 p-5 text-sm text-slate-700">
                        Tidak ada invoice yang dapat dibayar. Pastikan tidak ada pengajuan pembayaran yang masih menunggu verifikasi.
                    </div>
                @else
                    <form method="POST" action="{{ route('customer.payments.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-5">
                            <label for="invoice_id" class="block font-medium text-sm text-slate-700">Invoice</label>
                            <select name="invoice_id" id="invoice_id" class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 focus:border-[#026FAF] focus:ring-[#026FAF]" required>
                                <option value="">Pilih invoice</option>
                                @foreach ($invoices as $invoice)
                                    <option value="{{ $invoice->id }}" class="font-mono tabular-nums" @selected(old('invoice_id', $invoiceId) == $invoice->id)>
                                        {{ $invoice->invoice_number }}, Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}, jatuh tempo {{ optional($invoice->due_date)->format('d-m-Y') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('invoice_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-5">
                            <label for="method" class="block font-medium text-sm text-slate-700">Metode pembayaran</label>
                            <select name="method" id="method" class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 focus:border-[#026FAF] focus:ring-[#026FAF]" required>
                                <option value="">Pilih metode</option>
                                <option value="bank_transfer" @selected(old('method') === 'bank_transfer')>Transfer Bank</option>
                                <option value="e_wallet" @selected(old('method') === 'e_wallet')>E-Wallet</option>
                                @php
                                    $qrisImagePath = config('payments.qris.image_path');
                                    $qrisAvailable = config('payments.qris.enabled')
                                        && is_string($qrisImagePath)
                                        && is_file(public_path($qrisImagePath));
                                @endphp
                                <option value="qris" class="font-mono tabular-nums" @selected(old('method') === 'qris') @disabled(!$qrisAvailable)>
                                    QRIS (aktif {{ config('payments.qris.expiration_hours', 24) }} jam)
                                </option>
                            </select>
                            <p class="mt-1 text-sm text-slate-500">
                                @if ($qrisAvailable)
                                    QRIS akan aktif <span class="font-mono tabular-nums">{{ config('payments.qris.expiration_hours', 24) }}</span> jam sejak pengajuan dibuat.
                                @else
                                    QRIS belum dikonfigurasi oleh pengelola. Gunakan transfer bank atau e-wallet.
                                @endif
                            </p>
                            @error('method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-5">
                            <label for="proof_path" class="block font-medium text-sm text-slate-700">Bukti pembayaran</label>
                            <input type="file" name="proof_path" id="proof_path" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 focus:border-[#026FAF] focus:ring-[#026FAF]">
                            <p class="mt-1 text-sm text-slate-500">Opsional. JPG, PNG, atau PDF maksimal <span class="font-mono tabular-nums">2 MB</span>.</p>
                            @error('proof_path') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-6">
                            <label for="notes" class="block font-medium text-sm text-slate-700">Catatan</label>
                            <textarea name="notes" id="notes" rows="4" class="mt-1 block min-h-[44px] w-full rounded-lg border-slate-300 focus:border-[#026FAF] focus:ring-[#026FAF]" placeholder="Contoh: pembayaran bulan Oktober">{{ old('notes') }}</textarea>
                            @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        @error('payment') <p class="mb-4 text-sm text-red-600">{{ $message }}</p> @enderror

                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                                Kirim Pengajuan
                            </button>
                            <a href="{{ route('customer.payments.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">
                                Batal
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>