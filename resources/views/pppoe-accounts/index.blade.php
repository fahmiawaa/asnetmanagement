<x-app-layout>
    <div class="space-y-4">
        <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Manajemen Akun PPPoE</h2>
            <div class="flex flex-wrap items-center gap-2">
                @if (in_array(Auth::user()->role, ['owner', 'teknisi'], true))<form method="POST" action="{{ route('pppoe-accounts.sync') }}">@csrf<button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Sinkronkan MikroTik</button></form>@endif
                <a href="{{ route('customers.create') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Tambah Akun PPPoE</a>
            </div>
        </div>
        @if (session('success'))<div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert">{{ session('error') }}</div>@endif
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <form method="GET" action="{{ route('pppoe-accounts.index') }}" class="grid grid-cols-1 gap-3 border-b border-slate-200 p-4 sm:grid-cols-2 lg:grid-cols-4">
                <label class="block min-w-0">
                    <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat MikroTik</span>
                    <select name="device_id" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700"><option value="">Semua Perangkat</option>@foreach ($devices as $device)<option value="{{ $device->id }}" @selected((string) $deviceId === (string) $device->id)>{{ $device->name }}</option>@endforeach</select>
                </label>
                <label class="block min-w-0">
                    <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pencarian</span>
                    <span class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]"><img src="{{ asset('images/icons/search.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt=""><input type="search" name="q" value="{{ $search }}" placeholder="Cari Username atau Pelanggan..." class="h-11 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400"></span>
                </label>
                <label class="block min-w-0">
                    <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</span>
                    <select name="presence" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700"><option value="">Semua Status</option><option value="present" @selected($presence === 'present')>Provisioned</option><option value="missing" @selected($presence === 'missing')>Belum Ditemukan</option></select>
                </label>
                <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91] lg:self-end">Filter</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Username</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Profil Layanan</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat MikroTik</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Alamat IP</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sinkronisasi Terakhir</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($accounts as $account)
                            @php
                                $accountStatus = !$account->is_present ? 'missing' : ($account->disabled ? 'disabled' : ($account->provision_status === 'failed' ? 'failed' : 'provisioned'));
                            @endphp
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $account->username }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-700">{{ $account->customer->name ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $account->profile ?? $account->service ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $account->mikrotikDevice->name ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $account->remote_address ?? $account->local_address ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ optional($account->last_synced_at)->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ match($accountStatus) {'provisioned' => 'bg-emerald-600', 'disabled' => 'bg-slate-600', 'failed' => 'bg-red-600', default => 'bg-amber-600'} }}">{{ match($accountStatus) {'provisioned' => 'Provisioned', 'disabled' => 'Disabled', 'failed' => 'Failed', default => 'Missing'} }}</span></td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('pppoe-accounts.edit', $account) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50" title="Edit"><img src="{{ asset('images/icons/edit.svg') }}" class="h-4 w-4 opacity-60" alt=""></a>
                                        @if (!$account->is_present || in_array($account->provision_status, ['pending', 'failed'], true))<form action="{{ route('pppoe-accounts.provision', $account) }}" method="POST">@csrf<button class="inline-flex min-h-[44px] items-center rounded-lg bg-[#026FAF] px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]" title="Provision ulang">Sync</button></form>@elseif ($account->disabled)<form action="{{ route('pppoe-accounts.enable', $account) }}" method="POST">@csrf<button class="inline-flex min-h-[44px] items-center rounded-lg bg-emerald-600 px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-emerald-700" title="Aktifkan">Aktif</button></form>@else<form action="{{ route('pppoe-accounts.disable', $account) }}" method="POST">@csrf<button class="inline-flex min-h-[44px] items-center rounded-lg bg-red-600 px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-red-700" title="Nonaktifkan">Nonaktif</button></form>@endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data akun PPPoE.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $accounts->firstItem() ?? 0 }}-{{ $accounts->lastItem() ?? 0 }} dari {{ $accounts->total() }} akun</p>
                <div class="min-w-0">{{ $accounts->links() }}</div>
            </div>
        </section>
    </div>
    <script>window.setTimeout(function () { window.location.reload(); }, 60000);</script>
</x-app-layout>
