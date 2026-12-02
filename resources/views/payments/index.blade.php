<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Verifikasi Pembayaran</h2>
                <p class="mt-1 text-[11px] text-slate-500">Tinjau dan verifikasi pembayaran yang masuk.</p>
            </div>
            <a href="{{ route('payments.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">+ Tambah Pembayaran</a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Menunggu Verifikasi</p>
                <p class="mt-2 font-mono text-lg font-bold tabular-nums text-slate-900">Rp {{ number_format((float) $paymentStats['pending'], 0, ',', '.') }}</p>
            </div>
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Terverifikasi</p>
                <p class="mt-2 font-mono text-lg font-bold tabular-nums text-emerald-700">Rp {{ number_format((float) $paymentStats['verified'], 0, ',', '.') }}</p>
            </div>
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ditolak</p>
                <p class="mt-2 font-mono text-lg font-bold tabular-nums text-red-600">Rp {{ number_format((float) $paymentStats['rejected'], 0, ',', '.') }}</p>
            </div>
            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kedaluwarsa</p>
                <p class="mt-2 font-mono text-lg font-bold tabular-nums text-slate-500">Rp {{ number_format((float) $paymentStats['expired'], 0, ',', '.') }}</p>
            </div>
        </div>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <form method="GET" action="{{ route('payments.index') }}" class="flex flex-wrap items-center gap-2 border-b border-slate-200 px-5 py-4">
                <label class="relative min-w-[220px] flex-1">
                    <span class="sr-only">Cari invoice atau pelanggan</span>
                    <img src="{{ asset('images/icons/search.svg') }}" alt="" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 opacity-60">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari invoice, pelanggan..." class="min-h-[44px] w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                </label>
                <select name="method" class="min-h-[44px] rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]"><option value="">Semua Metode</option><option value="qris" @selected($method === 'qris')>QRIS</option><option value="bank_transfer" @selected($method === 'bank_transfer')>Transfer Bank</option><option value="cash" @selected($method === 'cash')>Tunai</option><option value="e_wallet" @selected($method === 'e_wallet')>E-Wallet</option></select>
                <select name="status" class="min-h-[44px] rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]"><option value="">Semua Status</option><option value="pending" @selected($status === 'pending')>Menunggu</option><option value="verified" @selected($status === 'verified')>Terverifikasi</option><option value="rejected" @selected($status === 'rejected')>Ditolak</option><option value="expired" @selected($status === 'expired')>Kedaluwarsa</option></select>
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($payments as $payment)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-700">{{ $payment->invoice->invoice_number ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-xs font-medium text-slate-900">{{ $payment->invoice->customer->name ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($payment->payment_date)->format('d/m/Y') ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] tabular-nums text-slate-600">{{ strtoupper($payment->method) }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $payment->status === 'verified' ? 'bg-emerald-600 text-white' : ($payment->status === 'pending' ? 'bg-amber-600 text-white' : 'bg-red-600 text-white') }}">{{ match($payment->status) {'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'expired' => 'Kedaluwarsa', default => 'Menunggu'} }}</span></td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right"><a href="{{ route('payments.show', $payment) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-3">
                <span class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $payments->firstItem() ?? 0 }}-{{ $payments->lastItem() ?? 0 }} dari {{ $payments->total() }} data</span>
                {{ $payments->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
