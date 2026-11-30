<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="min-w-0 truncate text-xl font-semibold tracking-tight text-slate-900">Monitoring Operasional</h2>
            <span @class([
                'inline-flex shrink-0 items-center rounded-lg px-2 py-1 text-[10px] font-semibold',
                'bg-emerald-600 text-white' => $report['status'] === 'healthy',
                'bg-amber-600 text-white' => $report['status'] === 'degraded',
                'bg-red-600 text-white' => $report['status'] === 'critical',
            ])>
                {{ strtoupper($report['status']) }}
            </span>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($report['checks'] as $check)
                <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="min-w-0 text-xs font-semibold text-slate-900">{{ $check['label'] }}</h3>
                        <span @class([
                            'inline-flex shrink-0 items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold',
                            'bg-emerald-600 text-white' => $check['status'] === 'healthy',
                            'bg-amber-600 text-white' => $check['status'] === 'warning',
                            'bg-red-600 text-white' => $check['status'] === 'critical',
                        ])>{{ strtoupper($check['status']) }}</span>
                    </div>
                    <p class="mt-3 text-[11px] text-slate-600">{{ $check['message'] }}</p>
                </div>
            @endforeach
        </div>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Status MikroTik</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left">
                    <thead class="bg-slate-100/80">
                        <tr>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Host</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sinkronisasi terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($devices as $device)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-2.5 text-xs font-semibold text-slate-900">{{ $device->name }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $device->host }}</td>
                                <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $device->connection_status === 'online' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white' }}">{{ $device->connection_status }}</span></td>
                                <td class="whitespace-nowrap px-4 py-2.5 font-mono text-[11px] tabular-nums text-slate-500">{{ $device->last_sync_at?->diffForHumans() ?? 'Belum pernah' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada perangkat MikroTik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Aksi isolir/restore gagal</h2>
                </div>
                <div class="space-y-3 p-5">
                    @forelse ($failedActions as $action)
                        <div class="rounded-2xl border border-slate-200 bg-white p-3">
                            <p class="text-xs font-semibold text-slate-900">{{ $action->customer?->name ?? 'Pelanggan tidak tersedia' }}, {{ $action->action }}</p>
                            <p class="mt-1 text-[11px] text-red-600">{{ $action->last_error ?: 'Tidak ada detail error.' }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada aksi gagal.</p>
                    @endforelse
                </div>
            </section>

            <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Queue job gagal</h2>
                </div>
                <div class="space-y-3 p-5">
                    @forelse ($failedJobs as $job)
                        <div class="rounded-2xl border border-slate-200 bg-white p-3">
                            <p class="text-xs font-semibold text-slate-900">{{ $job->queue }}</p>
                            <p class="mt-1 font-mono text-[11px] tabular-nums text-slate-500">{{ $job->failed_at }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada job gagal.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>