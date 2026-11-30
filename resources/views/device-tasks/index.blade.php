<x-app-layout>
    <div class="space-y-4">
        <div class="mb-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Task Perangkat</h2>
                <p class="mt-1 text-[13px] text-slate-500">Summon, reboot, dan perubahan WiFi yang dikirim ke GenieACS beserta hasil verifikasinya.</p>
            </div>
        </div>

        @if (! $tasksEnabled)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800" role="status">
                Task perangkat dinonaktifkan melalui konfigurasi <code>GENIEACS_TASKS_ENABLED</code>.
            </div>
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <form method="GET" action="{{ route('device-tasks.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <select name="type" aria-label="Filter tipe task" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua Tipe</option>
                    @foreach ($typeLabels as $value => $label)
                        <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" aria-label="Filter status task" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua Status</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
            </form>

            @error('status')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
            @error('type')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror

            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dibuat</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tipe</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ringkasan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Percobaan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pemohon</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($tasks as $task)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ $task->created_at->format('d M Y H:i:s') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        <a href="{{ route('ont-devices.show', $task->ontDevice) }}" class="font-mono text-xs font-semibold tabular-nums text-[#026FAF] hover:underline">{{ $task->ontDevice->serial_number ?? $task->ontDevice->genieacs_device_id }}</a>
                                        <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ $task->ontDevice->genieacs_device_id }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5">
                                        @if ($task->ontDevice->customer)
                                            <p class="text-xs font-semibold text-slate-900">{{ $task->ontDevice->customer->name }}</p>
                                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-slate-400">{{ $task->ontDevice->customer->customer_code }}</p>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-slate-600 px-2 py-0.5 text-[10px] font-semibold text-white">Belum dipetakan</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $typeLabels[$task->type] ?? $task->type }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $task->status === 'verified' ? 'bg-emerald-600' : ($task->status === 'failed' ? 'bg-red-600' : 'bg-amber-600') }}">{{ $statusLabels[$task->status] ?? $task->status }}</span></td>
                                    <td class="px-4 py-2.5 text-xs text-slate-600">
                                        @if ($task->safe_summary['ssid'] ?? null)
                                            SSID: <strong class="font-mono tabular-nums text-slate-900">{{ $task->safe_summary['ssid'] }}</strong>
                                        @else
                                            {{ $typeLabels[$task->type] ?? $task->type }}
                                        @endif
                                        @if ($task->error_message)
                                            <p class="mt-0.5 text-[11px] text-red-600" title="{{ $task->error_message }}">{{ $task->error_message }}</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $task->attempts }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $task->requestedBy->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        @if ($task->isOpen() && in_array(Auth::user()->role, ['owner', 'teknisi'], true))
                                            <form method="POST" action="{{ route('device-tasks.cancel', $task) }}"
                                                onsubmit="return confirm('Batalkan task ini?')">
                                                @csrf
                                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-red-600 px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-red-700">Batalkan</button>
                                            </form>
                                        @else
                                            <a href="{{ route('ont-devices.show', $task->ontDevice) }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50"><img src="{{ asset('images/icons/eye.svg') }}" class="mr-1 h-4 w-4 opacity-60" alt=""> Detail</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada task perangkat tercatat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan {{ $tasks->firstItem() ?? 0 }}-{{ $tasks->lastItem() ?? 0 }} dari {{ $tasks->total() }} data</p>
                    <div class="min-w-0">{{ $tasks->onEachSide(1)->links() }}</div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
