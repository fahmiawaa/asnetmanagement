<x-app-layout>
    <div class="space-y-6">
        <div class="min-w-0">
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Audit Log</h2>
            <p class="mt-1 text-[11px] text-slate-500">Telusuri aktivitas dan perubahan pada sistem.</p>
        </div>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-1 items-end gap-4 border-b border-slate-200 px-5 py-4 md:grid-cols-4">
                <label class="min-w-0">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pencarian</span>
                    <span class="relative mt-1 block">
                        <img src="{{ asset('images/icons/search.svg') }}" alt="" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 opacity-60">
                        <input type="search" name="q" value="{{ $search }}" placeholder="Pencarian" class="min-h-[44px] w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF]">
                    </span>
                </label>
                <label class="min-w-0">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</span>
                    <select name="action" class="mt-1 block min-h-[44px] w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]"><option value="">Semua Aksi</option>@foreach ($actions as $auditAction)<option value="{{ $auditAction }}" @selected($action === $auditAction)>{{ $auditAction }}</option>@endforeach</select>
                </label>
                <div>
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Rentang Tanggal</span>
                    <div class="mt-1 flex items-center gap-2">
                        <input type="date" name="date_from" value="{{ $dateFrom }}" aria-label="Dari tanggal" class="min-h-[44px] min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2 font-mono text-xs tabular-nums text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                        <span class="shrink-0 text-xs text-slate-400">/</span>
                        <input type="date" name="date_to" value="{{ $dateTo }}" aria-label="Sampai tanggal" class="min-h-[44px] min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2 font-mono text-xs tabular-nums text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                    </div>
                </div>
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Terapkan Filter</button>
            </form>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Waktu</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pengguna</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Deskripsi</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Modul</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Alamat IP</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Detail Metadata</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($logs as $log)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] tabular-nums text-slate-600">{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs font-medium text-slate-900">{{ $log->user->name ?? 'System' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] tabular-nums text-slate-700">{{ $log->action }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-600">{{ $log->description }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ ucfirst(strtok($log->action, '.')) }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] tabular-nums text-slate-600">{{ $log->ip_address ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5">
                                    @if ($log->metadata)
                                        <details class="group">
                                            <summary class="inline-flex min-h-[44px] cursor-pointer list-none items-center text-[11px] font-semibold text-[#026FAF] hover:underline">◉ Lihat Detail</summary>
                                            <pre class="mt-2 max-h-64 overflow-auto rounded-lg border border-slate-200 bg-slate-50 p-3 font-mono text-[10px] tabular-nums text-slate-700">{{ json_encode($log->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </details>
                                    @else
                                        <span class="inline-flex min-h-[44px] items-center text-[11px] text-slate-400">◉ Lihat Detail</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada aktivitas yang tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-3">
                <span class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $logs->firstItem() ?? 0 }}-{{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} entri</span>
                {{ $logs->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
