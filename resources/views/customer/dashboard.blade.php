<x-app-layout>
    @php
        $package = $customer->internetPackage;
        $statusLabels = [
            'active' => 'Aktif',
            'overdue' => 'Menunggak',
            'isolated' => 'Terisolir',
            'inactive' => 'Nonaktif',
        ];
        $statusLabel = $statusLabels[$customer->status] ?? ucfirst($customer->status);
        $qrisImagePath = config('payments.qris.image_path');
        $qrisAvailable = config('payments.qris.enabled')
            && is_string($qrisImagePath)
            && is_file(public_path($qrisImagePath));
        $currentInvoice = $currentInvoice ?? null;
        $mobileGreeting = \Illuminate\Support\Str::of($customer->name)->before(' ')->value();
    @endphp

    <div class="lg:hidden">
        <header class="flex min-h-[56px] items-center justify-between gap-3 border-b border-slate-200 bg-white px-4">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/icons/asnet-mark.svg') }}" alt="ASNet" class="h-7 w-7">
                <span class="text-sm font-semibold tracking-tight text-slate-900">ASNet</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[11px] text-slate-500">Halo, {{ $mobileGreeting ?: $customer->name }}</span>
                <a href="{{ route('profile.edit') }}" aria-label="Buka profil" class="grid min-h-[44px] min-w-[44px] place-items-center rounded-full bg-[#026FAF] text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </a>
            </div>
        </header>

        <div class="h-1 bg-[#026FAF]" aria-hidden="true"></div>

        <main class="space-y-4 px-4 py-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Layanan</h2>
                    <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $customer->status === 'active' ? 'bg-emerald-600 text-white' : ($customer->status === 'isolated' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ $statusLabel }}</span>
                </div>
                <h2 class="mt-3 text-xl font-semibold tracking-tight text-slate-900">{{ $package->name ?? 'Paket internet belum ditentukan' }}</h2>
                <p class="mt-1 text-[11px] text-slate-500">Layanan internet Anda</p>
                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-slate-200 pt-4 text-[11px] text-slate-600">
                    <span class="inline-flex items-center gap-1.5"><img src="{{ asset('images/icons/payment.svg') }}" alt="" class="h-3.5 w-3.5">Tagihan tanggal <span class="font-mono tabular-nums">{{ $customer->due_day }}</span></span>
                    <span class="font-mono tabular-nums">{{ $package?->download_speed ? $package->download_speed . ' Mbps' : 'Hubungi operator' }}</span>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900"><img src="{{ asset('images/icons/invoice.svg') }}" alt="" class="h-4 w-4">Tagihan Bulan Ini</h2>
                    @if ($currentInvoice)
                        <span class="inline-flex items-center rounded-lg bg-amber-600 px-2 py-0.5 text-[10px] font-semibold text-white">{{ $currentInvoice->status === 'overdue' ? 'Terlambat' : 'Belum bayar' }}</span>
                    @endif
                </div>
                <p class="mt-4 font-mono text-3xl font-bold tabular-nums tracking-tight text-slate-900">Rp {{ number_format((float) ($currentInvoice?->total_amount ?? $outstandingAmount), 0, ',', '.') }}</p>
                <p class="mt-2 text-[11px] text-slate-500">
                    @if ($currentInvoice?->due_date)
                        Jatuh tempo: <span class="font-mono tabular-nums">{{ $currentInvoice->due_date->translatedFormat('d M Y') }}</span>
                    @else
                        Tidak ada tagihan yang harus dibayar
                    @endif
                </p>
                <div class="mt-5 flex flex-wrap gap-2">
                    @if ($currentInvoice)
                        <a href="{{ route('customer.payments.create', ['invoice_id' => $currentInvoice->id]) }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                            <img src="{{ asset('images/icons/payment.svg') }}" alt="" class="h-4 w-4"> Bayar Sekarang
                        </a>
                    @else
                        <a href="{{ route('customer.invoices.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Lihat Riwayat Invoice</a>
                    @endif
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900"><img src="{{ asset('images/icons/qr.svg') }}" alt="" class="h-4 w-4">Pembayaran Cepat QRIS</h2>
                @if ($qrisAvailable)
                    <img class="mx-auto mt-4 h-48 w-48 object-contain" src="{{ asset($qrisImagePath) }}" alt="QRIS ASNet">
                    <p class="mt-3 text-center text-[11px] text-slate-600">Scan QRIS melalui aplikasi pembayaran Anda</p>
                    <p class="mt-1 text-center text-[11px] text-slate-400">QRIS aktif <span class="font-mono tabular-nums">{{ config('payments.qris.expiration_hours', 24) }}</span> jam sejak pengajuan dibuat.</p>
                @else
                    <div class="mt-4 rounded-xl border border-dashed border-slate-200 p-5 text-center">
                        <img src="{{ asset('images/icons/qr.svg') }}" alt="" class="mx-auto h-8 w-8">
                        <p class="mt-2 text-xs font-medium text-slate-700">QRIS belum tersedia</p>
                        <p class="mt-1 text-[11px] text-slate-500">Gunakan tombol Bayar Sekarang untuk mengajukan pembayaran.</p>
                    </div>
                @endif
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 pb-3">
                    <h2 class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900"><img src="{{ asset('images/icons/clock.svg') }}" alt="" class="h-4 w-4">Riwayat Pembayaran</h2>
                    <a href="{{ route('customer.payments.index') }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Lihat semua</a>
                </div>
                @forelse ($payments as $payment)
                    <a class="flex min-h-[44px] items-center justify-between gap-3 border-b border-slate-100 py-2.5 last:border-0" href="{{ route('customer.payments.show', $payment) }}">
                        <span class="min-w-0 truncate text-[11px] text-slate-600"><span class="font-mono tabular-nums">{{ optional($payment->payment_date)->translatedFormat('d M Y') ?? '-' }}</span> · {{ $payment->method === 'qris' ? 'QRIS' : ($payment->method === 'e_wallet' ? 'E-Wallet' : 'Transfer Bank') }}</span>
                        <span class="shrink-0 font-mono text-xs font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</span>
                    </a>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400">Belum ada riwayat pembayaran.</p>
                @endforelse
            </section>
        </main>
    </div>

    {{-- Desktop pelanggan memakai shell dan pola visual yang sama dengan dashboard admin. --}}
    <div class="hidden lg:block">
        <section class="rounded-2xl border border-slate-200 bg-white p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">ASNET CUSTOMER PORTAL</p>
                    <h2 class="mt-2 text-xl font-semibold tracking-tight text-slate-900">Selamat datang, {{ $customer->name }}</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Ringkasan layanan, tagihan, dan pembayaran internet Anda.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('customer.invoices.index') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                        <img src="{{ asset('images/icons/invoice.svg') }}" alt="" class="h-4 w-4"> Lihat invoice
                    </a>
                    <a href="{{ route('customer.payments.create') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-slate-200 px-3 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">
                        <img src="{{ asset('images/icons/payment.svg') }}" alt="" class="h-4 w-4"> Bayar tagihan
                    </a>
                </div>
            </div>
        </section>

        <section class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan akun pelanggan">
            <article class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status layanan</p>
                    <img src="{{ asset('images/icons/customers.svg') }}" class="h-4 w-4" alt="">
                </div>
                <p class="mt-4 text-lg font-bold text-slate-900">{{ $statusLabel }}</p>
                <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $customer->customer_code }}</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Paket internet</p>
                    <img src="{{ asset('images/icons/package.svg') }}" class="h-4 w-4" alt="">
                </div>
                <p class="mt-4 truncate text-lg font-bold text-slate-900">{{ $package?->name ?? 'Belum diatur' }}</p>
                <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $package?->download_speed ? $package->download_speed . ' Mbps' : 'Hubungi operator' }}</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tagihan berjalan</p>
                    <img src="{{ asset('images/icons/invoice.svg') }}" class="h-4 w-4" alt="">
                </div>
                <p class="mt-4 font-mono text-lg font-bold tabular-nums text-slate-900">Rp {{ number_format((float) $outstandingAmount, 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-slate-400">{{ $currentInvoice ? 'Menunggu pembayaran' : 'Tidak ada tagihan' }}</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Koneksi PPPoE</p>
                    <img src="{{ asset('images/icons/pppoe.svg') }}" class="h-4 w-4" alt="">
                </div>
                <p class="mt-4 text-lg font-bold text-slate-900">{{ $customer->pppoeAccount?->disabled ? 'Nonaktif' : ($customer->pppoeAccount ? 'Terhubung' : 'Belum ada') }}</p>
                <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-400">{{ $customer->pppoeAccount?->username ?? 'Akun belum dibuat' }}</p>
            </article>
        </section>

        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-12">
            <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white lg:col-span-8">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div class="min-w-0">
                        <h2 class="text-sm font-semibold text-slate-900">Invoice Terbaru</h2>
                        <p class="mt-1 text-[11px] text-slate-500">Daftar tagihan akun Anda.</p>
                    </div>
                    <a href="{{ route('customer.invoices.index') }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nomor Invoice</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($invoices as $invoice)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-900"><a href="{{ route('customer.invoices.show', $invoice) }}" class="hover:text-[#026FAF]">{{ $invoice->invoice_number }}</a></td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->format('d M Y') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $invoice->status === 'paid' ? 'bg-emerald-600 text-white' : ($invoice->status === 'overdue' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ ucfirst($invoice->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada invoice.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white lg:col-span-4">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Ringkasan akun</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Informasi layanan pelanggan.</p>
                </div>
                <dl class="divide-y divide-slate-100 px-5">
                    <div class="flex items-start justify-between gap-3 py-2.5"><dt class="text-[11px] text-slate-500">Nama pelanggan</dt><dd class="text-right text-xs font-medium text-slate-900">{{ $customer->name }}</dd></div>
                    <div class="flex items-start justify-between gap-3 py-2.5"><dt class="text-[11px] text-slate-500">WhatsApp</dt><dd class="text-right font-mono text-xs tabular-nums text-slate-900">{{ $customer->whatsapp_number ?: '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3 py-2.5"><dt class="text-[11px] text-slate-500">Jatuh tempo</dt><dd class="text-right font-mono text-xs tabular-nums text-slate-900">Tanggal {{ $customer->due_day }}</dd></div>
                    <div class="flex items-start justify-between gap-3 py-2.5"><dt class="text-[11px] text-slate-500">Alamat</dt><dd class="max-w-[60%] text-right text-xs text-slate-900">{{ $customer->address ?: '-' }}</dd></div>
                </dl>
                <div class="border-t border-slate-200 px-5 py-4">
                    <a href="{{ route('profile.edit') }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Buka pengaturan profil</a>
                </div>
            </section>
        </div>

        <section class="mt-4 min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900">Riwayat Pembayaran</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Pembayaran terakhir yang tercatat pada akun Anda.</p>
                </div>
                <a href="{{ route('customer.payments.index') }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tanggal</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Metode</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($payments as $payment)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($payment->payment_date)->format('d M Y') ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-900"><a href="{{ route('customer.payments.show', $payment) }}" class="hover:text-[#026FAF]">{{ $payment->invoice->invoice_number ?? '-' }}</a></td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $payment->method === 'qris' ? 'QRIS' : ($payment->method === 'e_wallet' ? 'E-Wallet' : 'Transfer Bank') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs tabular-nums text-slate-900">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5">
                                    <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $payment->status === 'verified' ? 'bg-emerald-600 text-white' : ($payment->status === 'rejected' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ ucfirst($payment->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada riwayat pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>