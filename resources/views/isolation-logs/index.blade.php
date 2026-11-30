<x-app-layout>
    <x-slot name="header">
        <h2 class="truncate text-xl font-semibold tracking-tight text-slate-900">
            {{ __('Log Isolir dan Restore') }}
        </h2>
    </x-slot>

    <div class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <h3 class="text-sm font-semibold text-slate-900">Histori Simulasi Isolir</h3>
            <form method="GET" action="{{ route('isolation-logs.index') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari customer, invoice, catatan..." class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 placeholder:text-slate-400 focus:border-[#026FAF] lg:col-span-2">

                <select name="action" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua tindakan</option>
                    <option value="isolate" @selected($action === 'isolate')>Isolate</option>
                    <option value="restore" @selected($action === 'restore')>Restore</option>
                </select>

                <select name="approval_status" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua approval</option>
                    <option value="pending" @selected($approvalStatus === 'pending')>Pending</option>
                    <option value="approved" @selected($approvalStatus === 'approved')>Approved</option>
                    <option value="processing" @selected($approvalStatus === 'processing')>Processing</option>
                    <option value="rejected" @selected($approvalStatus === 'rejected')>Rejected</option>
                    <option value="executed" @selected($approvalStatus === 'executed')>Executed</option>
                    <option value="failed" @selected($approvalStatus === 'failed')>Failed</option>
                </select>

                <select name="execution_mode" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua mode</option>
                    <option value="simulation" @selected($executionMode === 'simulation')>Simulation</option>
                    <option value="real" @selected($executionMode === 'real')>Real</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
                    <a href="{{ route('isolation-logs.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50">Reset</a>
                </div>

                <input type="date" name="date_from" value="{{ $dateFrom }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
            </form>
        </section>

        @if ($logs->isEmpty())
            <p class="rounded-xl border border-slate-200 bg-white px-4 py-6 text-center text-xs text-slate-500">Belum ada log isolir atau restore.</p>
        @else
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1100px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Invoice</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Lama</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Baru</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Mode</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Approval</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Waktu</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Retry</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($logs as $log)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs font-semibold text-slate-900">{{ $log->customer->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $log->invoice->invoice_number ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $log->action }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $log->old_status ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $log->new_status ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $log->execution_mode }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ match($log->approval_status) {'approved' => 'bg-emerald-600', 'executed' => 'bg-emerald-600', 'rejected' => 'bg-red-600', 'failed' => 'bg-red-600', 'pending' => 'bg-amber-600', default => 'bg-slate-600'} }}">{{ $log->approval_status }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        @if ($log->approval_status === 'pending')
                                            <div class="flex flex-wrap gap-1">
                                                <form action="{{ route('isolation-logs.approve', $log) }}" method="POST" onsubmit="return confirm('Setujui kandidat isolir ini?')">
                                                    @csrf
                                                    <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-emerald-600 px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-emerald-700">Setujui</button>
                                                </form>
                                                <form action="{{ route('isolation-logs.reject', $log) }}" method="POST" onsubmit="return confirm('Tolak kandidat isolir ini?')">
                                                    @csrf
                                                    <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-red-600 px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-red-700">Tolak</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Sudah diproses</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ optional($log->executed_at)->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">
                                        <div>Percobaan: {{ $log->attempt_count }}</div>
                                        <div>Berikutnya: {{ optional($log->next_retry_at)->format('d-m-Y H:i') ?? '-' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">
                                        @if ($log->last_error)
                                            <p class="text-red-600">{{ $log->last_error }}</p>
                                        @endif
                                        <div>{{ $log->notes ?? '-' }}</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
            <div class="mt-4">{{ $logs->links() }}</div>
        @endif

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert">{{ session('error') }}</div>
        @endif
    </div>
</x-app-layout>