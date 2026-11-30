<x-app-layout>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Daftar Pelanggan</h1>
            <p class="mt-1 text-[13px] text-slate-500">Kelola data pelanggan, paket, dan status layanan.</p>
        </div>
        <a href="{{ route('customers.create') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]"><span aria-hidden="true">+</span> Pelanggan Baru</a>
    </div>

    <section class="asnet-card overflow-hidden">
        <form method="GET" action="{{ route('customers.index') }}" class="asnet-filter flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center">
            <label class="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]">
                <img src="{{ asset('images/icons/search.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt="">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" class="h-10 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
            </label>
            <select name="status" aria-label="Filter status" class="h-10 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 sm:w-40">
                <option value="">Semua Status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="package_id" aria-label="Filter paket" class="h-10 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 sm:w-44">
                <option value="">Semua Paket</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected((string) $packageId === (string) $package->id)>{{ $package->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex h-10 shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="asnet-table min-w-[900px]">
                <thead class="bg-slate-100">
                    <tr>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode Pelanggan</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Paket</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">WhatsApp</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">IP Address</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($customers as $customer)
                        @php
                            $statusTone = match ($customer->status) {
                                'active' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'isolated' => 'border-red-200 bg-red-50 text-red-700',
                                'overdue' => 'border-amber-200 bg-amber-50 text-amber-700',
                                default => 'border-slate-200 bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $customer->customer_code }}</td>
                            <td class="px-4 py-2.5 font-medium text-slate-900">{{ $customer->name }}</td>
                            <td class="px-4 py-2.5 text-slate-600">{{ $customer->internetPackage->name ?? '-' }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $customer->whatsapp_number ?? '-' }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $customer->pppoeAccount->remote_address ?? '-' }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $customer->due_day }} {{ now()->translatedFormat('M Y') }}</td>
                            <td class="px-4 py-2.5">
                                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $statusTone }}">{{ $statuses[$customer->status] ?? $customer->status }}</span>
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('customers.show', $customer) }}" class="inline-flex min-h-9 items-center gap-1 rounded-md px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-sky-50"><img src="{{ asset('images/icons/eye.svg') }}" class="h-3.5 w-3.5" alt=""> Detail</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="inline-flex min-h-9 items-center gap-1 rounded-md px-2 text-[11px] font-medium text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900"><img src="{{ asset('images/icons/edit.svg') }}" class="h-3.5 w-3.5" alt=""> Ubah</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="asnet-table-footer flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $customers->firstItem() ?? 0 }}-{{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} data</p>
            <div class="min-w-0">{{ $customers->onEachSide(1)->links() }}</div>
        </div>
    </section>
</x-app-layout>
