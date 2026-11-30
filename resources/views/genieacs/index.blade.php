<x-app-layout>
    <div class="space-y-4">
        <div class="mb-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">GenieACS</h2>
                <p class="mt-1 text-[13px] text-slate-500">Konfigurasi NBI internal, uji koneksi, dan sinkronisasi snapshot ONT.</p>
            </div>
        </div>

        @if ($syncStale)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800" role="status">
                Sinkronisasi GenieACS sudah lebih dari {{ config('genieacs.sync_max_age_minutes') }} menit atau belum pernah berjalan.
            </div>
        @endif

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Server Terdaftar</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">{{ $servers->count() }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Server Aktif</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">{{ $servers->where('is_active', true)->count() }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total ONT Tersinkron</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-emerald-600">{{ $ontTotal }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Koneksi Gagal</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-red-600">{{ $servers->where('connection_status', 'failed')->count() }}</p></div>
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">URL NBI</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Autentikasi</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Last Sync</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">ONT</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($servers as $server)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5">
                                    <p class="text-xs font-semibold text-slate-900">{{ $server->name }}</p>
                                    @unless ($server->is_active)
                                        <p class="mt-0.5 text-[11px] text-slate-400">Nonaktif</p>
                                    @endunless
                                </td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $server->base_url }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">
                                    @if ($server->username)
                                        {{ $server->username }}
                                    @else
                                        Tanpa autentikasi
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $server->connection_status === 'connected' ? 'bg-emerald-600' : ($server->connection_status === 'failed' ? 'bg-red-600' : 'bg-slate-600') }}">{{ ucfirst($server->connection_status) }}</span></td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">
                                    @if ($server->last_sync_at)
                                        <span title="{{ $server->last_sync_at->format('d M Y H:i:s') }}">{{ $server->last_sync_at->diffForHumans() }}</span>
                                    @else
                                        Belum pernah
                                    @endif
                                    @if ($server->last_error_at)
                                        <p class="mt-0.5 text-[11px] text-red-600" title="{{ $server->last_error_message }}">Terakhir gagal {{ $server->last_error_at->diffForHumans() }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $server->ont_devices_count }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if (Auth::user()->role === 'owner')
                                            <form method="POST" action="{{ route('genieacs.test') }}">
                                                @csrf
                                                <input type="hidden" name="server_id" value="{{ $server->id }}">
                                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Uji Koneksi</button>
                                            </form>
                                            <form method="POST" action="{{ route('genieacs.sync') }}">
                                                @csrf
                                                <input type="hidden" name="server_id" value="{{ $server->id }}">
                                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Sinkronkan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada server GenieACS. Tambahkan konfigurasi NBI di bawah atau jalankan <code>php artisan genieacs:configure</code>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if (Auth::user()->role === 'owner')
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Simpan Konfigurasi Server</h2>
                <form method="POST" action="{{ route('genieacs.store') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
                    @csrf
                    <label class="block min-w-0">
                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama Server</span>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama server, contoh: GenieACS Utama" maxlength="100" required class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                    </label>
                    <label class="block min-w-0">
                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">URL NBI</span>
                        <input type="url" name="base_url" value="{{ old('base_url') }}" placeholder="http://genieacs:7557" maxlength="255" required class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                    </label>
                    <label class="block min-w-0">
                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Username</span>
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="Username Basic Auth (opsional)" maxlength="100" autocomplete="off" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                    </label>
                    <label class="block min-w-0">
                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Password</span>
                        <input type="password" name="password" value="" placeholder="Password Basic Auth (opsional)" maxlength="255" autocomplete="new-password" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                    </label>
                    <label class="flex min-h-[44px] items-center gap-2 self-end text-xs text-slate-700">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="h-4 w-4 rounded border-slate-300 text-[#026FAF] focus:ring-[#026FAF]">
                        <span>Aktif</span>
                    </label>
                    <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan</button>
                </form>

                @if ($errors->any())
                    <ul class="mt-3 space-y-1 text-xs text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <p class="mt-3 text-xs text-slate-500">
                    Password disimpan terenkripsi dan tidak pernah ditampilkan kembali. NBI GenieACS hanya boleh
                    diakses dari jaringan internal.
                </p>
            </section>
        @endif
    </div>
</x-app-layout>
