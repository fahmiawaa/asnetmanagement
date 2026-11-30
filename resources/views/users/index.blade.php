<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Manajemen Pengguna</h2>
                <p class="mt-1 text-[11px] text-slate-500">Kelola akses dan status akun pengguna.</p>
            </div>
            <a href="{{ route('users.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">+ Tambah User</a>
        </div>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-center gap-2 border-b border-slate-200 px-5 py-4">
                <label class="relative min-w-[220px] flex-1">
                    <span class="sr-only">Cari pengguna</span>
                    <img src="{{ asset('images/icons/search.svg') }}" alt="" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 opacity-60">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari pengguna..." class="min-h-[44px] w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                </label>
                <select name="role" class="min-h-[44px] rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]"><option value="">Semua Role</option>@foreach (['owner' => 'Owner', 'admin' => 'Admin', 'teknisi' => 'Teknisi', 'pelanggan' => 'Pelanggan'] as $value => $label)<option value="{{ $value }}" @selected($role === $value)>{{ $label }}</option>@endforeach</select>
                <select name="active" class="min-h-[44px] rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]"><option value="">Semua Status</option><option value="1" @selected($active === '1')>Aktif</option><option value="0" @selected($active === '0')>Nonaktif</option></select>
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Email</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Role</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan Terkait</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Aktif</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aktivitas Terakhir</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs font-semibold text-slate-900">{{ $user->name }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-600">{{ $user->email }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ ucfirst($user->role) }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $user->customer ? 'ID: ' . $user->customer->customer_code : '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5">
                                    @if ($user->is(auth()->user()))
                                        <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $user->active ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white' }}">{{ $user->active ? 'Aktif' : 'Nonaktif' }}</span>
                                    @else
                                        <form method="POST" action="{{ route('users.toggle', $user) }}" onsubmit="return confirm(@js('Ubah status akun ' . $user->name . '?'))">
                                            @csrf
                                            <button type="submit" title="Klik untuk mengubah status akun" class="inline-flex min-h-[44px] items-center rounded-lg px-2 text-[10px] font-semibold transition-colors duration-150 {{ $user->active ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-red-600 text-white hover:bg-red-700' }}">{{ $user->active ? 'Aktif' : 'Nonaktif' }}</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] tabular-nums text-slate-500">{{ optional($user->updated_at)->diffForHumans() }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right"><a href="{{ route('users.edit', $user) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-3 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-3">
                <span class="font-mono text-[11px] tabular-nums text-slate-500">{{ $users->firstItem() ?? 0 }} dari {{ $users->total() }} pengguna</span>
                {{ $users->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
