<x-app-layout>
    @php
        $methodLabels = [
            'manual' => 'Manual',
            'pppoe_mac' => 'PPPoE MAC',
            'pppoe_ip' => 'PPPoE IP',
            'pppoe_mac_ip' => 'PPPoE MAC + IP',
        ];
        $duration = function (?int $seconds): string {
            if ($seconds === null) {
                return '-';
            }

            return \Carbon\CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2, 'short' => true]);
        };
        $dash = fn ($value) => filled($value) ? $value : '-';
    @endphp

    <div class="space-y-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-mono text-[11px] font-medium text-slate-400">Beranda / Network / ONT Devices</p>
                <h2 class="mt-2 font-mono text-xl font-semibold tabular-nums text-slate-900">{{ $ontDevice->serial_number ?? $ontDevice->genieacs_device_id }}</h2>
            </div>
            <a href="{{ route('ont-devices.index') }}" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Kembali ke Daftar</a>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Identitas Perangkat</h2>
                <dl class="mt-4 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                    <div><dt>Device ID</dt><dd>{{ $ontDevice->genieacs_device_id }}</dd></div>
                    <div><dt>Serial Number</dt><dd>{{ $dash($ontDevice->serial_number) }}</dd></div>
                    <div><dt>PON MAC</dt><dd>{{ $dash($ontDevice->pon_mac) }}</dd></div>
                    <div><dt>Vendor</dt><dd>{{ $dash($ontDevice->manufacturer) }}</dd></div>
                    <div><dt>OUI</dt><dd>{{ $dash($ontDevice->oui) }}</dd></div>
                    <div><dt>Model</dt><dd>{{ $dash($ontDevice->product_class) }}</dd></div>
                    <div><dt>Firmware</dt><dd>{{ $dash($ontDevice->software_version) }}</dd></div>
                    <div><dt>PON Mode</dt><dd>{{ strtoupper($ontDevice->pon_mode) }}</dd></div>
                    <div><dt>Server ACS</dt><dd>{{ $ontDevice->genieacsServer->name ?? '-' }}</dd></div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Status ACS</h2>
                <dl class="mt-4 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                    <div>
                        <dt>Status Saat Ini</dt>
                        <dd><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $liveStatus === 'online' ? 'bg-emerald-600' : ($liveStatus === 'warning' ? 'bg-amber-600' : 'bg-red-600') }}">{{ $statusLabels[$liveStatus] ?? $liveStatus }}</span></dd>
                    </div>
                    @if ($liveStatus !== $ontDevice->connection_status)
                        <div>
                            <dt>Snapshot Sinkron</dt>
                            <dd><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $ontDevice->connection_status === 'online' ? 'bg-emerald-600' : ($ontDevice->connection_status === 'warning' ? 'bg-amber-600' : 'bg-red-600') }}">{{ $statusLabels[$ontDevice->connection_status] ?? $ontDevice->connection_status }}</span></dd>
                        </div>
                    @endif
                    <div>
                        <dt>Last Inform</dt>
                        <dd>
                            @if ($ontDevice->last_inform_at)
                                {{ $ontDevice->last_inform_at->format('d M Y H:i:s') }}
                                <small class="mt-1 block text-[11px] text-slate-400">{{ $ontDevice->last_inform_at->diffForHumans() }}</small>
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>Interval Inform</dt>
                        <dd>
                            {{ $ontDevice->inform_interval_seconds ? $ontDevice->inform_interval_seconds.' detik' : 'Tidak dilaporkan (fallback '.config('genieacs.fallback_inform_interval_seconds').' detik)' }}
                        </dd>
                    </div>
                    <div><dt>Batas Online / Warning</dt><dd>≤ {{ $onlineWithinSeconds }} dtk / ≤ {{ $warningWithinSeconds }} dtk</dd></div>
                    <div><dt>IP TR-069</dt><dd>{{ $dash($ontDevice->ip_address) }}</dd></div>
                    <div><dt>IP PPPoE</dt><dd>{{ $dash($ontDevice->pppoe_ip) }}</dd></div>
                    <div><dt>MAC PPPoE</dt><dd>{{ $dash($ontDevice->pppoe_mac) }}</dd></div>
                    <div><dt>Sinkron Terakhir</dt><dd>{{ $ontDevice->last_synced_at?->format('d M Y H:i:s') ?? '-' }}</dd></div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Redaman Optik &amp; Perangkat</h2>
                <dl class="mt-4 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                    <div>
                        <dt>RX Power</dt>
                        <dd>
                            @if ($ontDevice->rx_power_dbm !== null)
                                <span class="font-mono text-sm font-bold tabular-nums {{ $ontDevice->rx_power_quality === 'good' ? 'text-emerald-700' : ($ontDevice->rx_power_quality === 'warning' ? 'text-amber-600' : 'text-red-600') }}">{{ number_format((float) $ontDevice->rx_power_dbm, 2) }} dBm</span>
                                <small class="mt-1 block text-[11px] text-slate-400">{{ $qualityLabels[$ontDevice->rx_power_quality] ?? $ontDevice->rx_power_quality }}</small>
                            @else
                                <span class="text-xs text-slate-400">Tidak valid / tidak tersedia</span>
                            @endif
                        </dd>
                    </div>
                    <div><dt>Nilai Mentah</dt><dd>{{ $dash($ontDevice->rx_power_raw) }}</dd></div>
                    <div><dt>Sumber</dt><dd>{{ $dash($ontDevice->rx_power_source) }}</dd></div>
                    <div><dt>Diambil Pada</dt><dd>{{ $ontDevice->rx_power_collected_at?->format('d M Y H:i:s') ?? '-' }}</dd></div>
                    <div>
                        <dt>Ambang RX ({{ strtoupper($ontDevice->pon_mode) }})</dt>
                        <dd>
                            Baik {{ $rxThresholds['overload_above'] }} s.d. {{ $rxThresholds['good_min'] }} dBm ·
                            Warning ≥ {{ $rxThresholds['warning_min'] }} dBm ·
                            Kritis &lt; {{ $rxThresholds['warning_min'] }} dBm
                        </dd>
                    </div>
                    <div>
                        <dt>Temperatur</dt>
                        <dd>
                            {{ $ontDevice->temperature_celsius !== null ? number_format((float) $ontDevice->temperature_celsius, 1).' °C' : '-' }}
                            @if ($ontDevice->temperature_raw !== null && $ontDevice->temperature_celsius === null)
                                <small class="mt-1 block text-[11px] text-slate-400">nilai mentah tidak valid: {{ $ontDevice->temperature_raw }}</small>
                            @endif
                        </dd>
                    </div>
                    <div><dt>Uptime Perangkat</dt><dd>{{ $duration($ontDevice->device_uptime_seconds) }}</dd></div>
                    <div><dt>Uptime PPPoE</dt><dd>{{ $duration($ontDevice->pppoe_uptime_seconds) }}</dd></div>
                    <div><dt>Perangkat WiFi Aktif</dt><dd>{{ $ontDevice->active_wifi_devices ?? '-' }}</dd></div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Mapping Pelanggan</h2>

                @error('customer_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror

                @if ($ontDevice->customer)
                    <dl class="mt-4 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                        <div>
                            <dt>Pelanggan</dt>
                            <dd><a href="{{ route('customers.show', $ontDevice->customer) }}" class="inline-flex min-h-[44px] items-center">{{ $ontDevice->customer->name }}</a> <small class="mt-1 block text-[11px] text-slate-400">{{ $ontDevice->customer->customer_code }}</small></dd>
                        </div>
                        <div><dt>Username PPPoE</dt><dd>{{ $ontDevice->customer->pppoeAccount->username ?? '-' }}</dd></div>
                        <div><dt>Metode</dt><dd>{{ $methodLabels[$ontDevice->mapping_method] ?? $dash($ontDevice->mapping_method) }}</dd></div>
                        <div><dt>Confidence</dt><dd>{{ $ontDevice->mapping_confidence !== null ? $ontDevice->mapping_confidence.'%' : '-' }}</dd></div>
                        <div><dt>Dipetakan Oleh</dt><dd>{{ $ontDevice->mappedBy->name ?? '-' }}</dd></div>
                        <div><dt>Waktu</dt><dd>{{ $ontDevice->mapped_at?->format('d M Y H:i') ?? '-' }}</dd></div>
                    </dl>

                    @if ($canManageMapping)
                        <form method="POST" action="{{ route('ont-devices.mapping.destroy', $ontDevice) }}" onsubmit="return confirm('Lepas mapping ONT ini dari pelanggan?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-red-600 px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-red-700">Lepas Mapping</button>
                        </form>
                    @endif
                @else
                    <p class="text-xs text-slate-500"><span class="inline-flex items-center rounded-md bg-slate-600 px-2 py-0.5 text-[10px] font-semibold text-white">Belum dipetakan</span> ONT ini masuk antrean pemeriksaan.</p>

                    @if ($canManageMapping)
                        @if ($candidates->isNotEmpty())
                            <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kandidat dari sesi PPPoE aktif</h3>
                            <ul class="mt-3 space-y-2">
                                @foreach ($candidates as $candidate)
                                    <li class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="min-w-0">
                                            <strong class="text-xs font-semibold text-slate-900">{{ $candidate['customer']->name }}</strong>
                                            <small class="mt-1 block text-[11px] text-slate-400">{{ $candidate['customer']->customer_code }} · {{ $methodLabels[$candidate['method']] ?? $candidate['method'] }} · {{ $candidate['confidence'] }}%</small>
                                        </div>
                                        <form method="POST" action="{{ route('ont-devices.mapping.update', $ontDevice) }}" onsubmit="return confirm('Petakan ONT ini ke pelanggan kandidat tersebut?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="customer_id" value="{{ $candidate['customer']->id }}">
                                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Petakan</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pilih pelanggan secara manual</h3>
                        <form method="POST" action="{{ route('ont-devices.mapping.update', $ontDevice) }}" class="mt-3 flex flex-col gap-2 sm:flex-row" onsubmit="return confirm('Petakan ONT ini ke pelanggan yang dipilih?')">
                            @csrf
                            @method('PATCH')
                            <select name="customer_id" required aria-label="Pilih pelanggan" class="h-11 min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                                <option value="">Pilih pelanggan tanpa ONT...</option>
                                @foreach ($assignableCustomers as $customer)
                                    <option value="{{ $customer->id }}" @selected((string) old('customer_id') === (string) $customer->id)>{{ $customer->name }} ({{ $customer->customer_code }})</option>
                                @endforeach
                            </select>
                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Petakan</button>
                        </form>
                    @else
                        <p class="mt-1 block text-[11px] text-slate-400">Hanya owner dan teknisi yang dapat mengubah mapping.</p>
                    @endif
                @endif
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-sm font-semibold text-slate-900">Posisi Topologi</h2>@if ($topologyPath)<a href="{{ route('network.topology', ['focus' => $ontDevice->network_node_id]) }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Lihat di peta topologi</a>@endif</div>
            @if ($topologyPath)
                <p class="mt-4 flex flex-wrap items-center gap-2 text-xs text-slate-700">
                    @foreach ($topologyPath as $step)
                        <span class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-slate-50 px-2 py-1 font-mono text-[10px] font-semibold uppercase tabular-nums text-slate-600">{{ strtoupper(str_replace('_', ' ', $step['type'])) }}</span> {{ $step['name'] }}@if (! $loop->last) <span aria-hidden="true">→</span> @endif
                    @endforeach
                </p>
            @else
                <p class="text-xs text-slate-500">ONT ini belum dipasang pada topologi jaringan.</p>
            @endif
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-sm font-semibold text-slate-900">Riwayat Status</h2></div>
            <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse text-left">
                <thead class="bg-slate-100/80"><tr>
                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Waktu</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perubahan</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Last Inform</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">RX Power</th>
                    <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Sumber</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($histories as $history)
                        <tr class="transition-colors duration-150 hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ $history->observed_at->format('d M Y H:i:s') }}</td>
                            <td class="whitespace-nowrap px-4 py-2.5">
                                @if ($history->old_status)
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $history->old_status === 'online' ? 'bg-emerald-600' : ($history->old_status === 'warning' ? 'bg-amber-600' : 'bg-red-600') }}">{{ $statusLabels[$history->old_status] ?? $history->old_status }}</span> →
                                @endif
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $history->new_status === 'online' ? 'bg-emerald-600' : ($history->new_status === 'warning' ? 'bg-amber-600' : 'bg-red-600') }}">{{ $statusLabels[$history->new_status] ?? $history->new_status }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ $history->last_inform_at?->format('d M Y H:i:s') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $history->rx_power_dbm !== null ? number_format((float) $history->rx_power_dbm, 2).' dBm' : '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $history->source }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada riwayat perubahan status.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-slate-900">Task Perangkat</h2>
                <a href="{{ route('device-tasks.index') }}" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline">Semua task</a>
            </div>

            @if (! $tasksEnabled)
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800" role="status">
                    Task perangkat dinonaktifkan. Set <code>GENIEACS_TASKS_ENABLED=true</code> untuk mengaktifkan summon, reboot, dan perubahan WiFi.
                </div>
            @elseif (! $canRunTask)
                <p class="text-xs text-slate-500">Hanya Owner dan Teknisi yang dapat menjalankan task perangkat.</p>
            @endif

            @if ($tasksEnabled && $canRunTask)
                <div class="mt-4 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('ont-devices.tasks.summon', $ontDevice) }}"
                        onsubmit="return confirm('Kirim connection request ke ONT ini?')">
                        @csrf
                        <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]" @disabled(in_array('summon', $openTaskTypes, true))>
                            Summon
                        </button>
                    </form>

                    <form method="POST" action="{{ route('ont-devices.tasks.reboot', $ontDevice) }}"
                        onsubmit="return confirm('Reboot ONT ini? Pastikan pelanggan siap terputus sejenak.')">
                        @csrf
                        <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]" @disabled(in_array('reboot', $openTaskTypes, true))>
                            Reboot
                        </button>
                    </form>
                </div>

                @if ($profiles->isEmpty())
                    <p class="text-xs text-slate-500">
                        Belum ada profil parameter terverifikasi untuk perangkat ini, sehingga perubahan WiFi belum dapat dijalankan.
                    </p>
                @else
                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ubah SSID &amp; Password WiFi</h3>
                    <p class="mt-1 block text-[11px] text-slate-400">Password lama tidak pernah dibaca atau ditampilkan. Sistem hanya menulis nilai baru.</p>
                    <form method="POST" action="{{ route('ont-devices.tasks.wifi', $ontDevice) }}"
                        onsubmit="return confirm('Kirim perubahan SSID dan password WiFi ke ONT ini?')">
                        @csrf
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <label class="block min-w-0">
                                <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">SSID</span>
                                <input type="text" name="ssid" value="{{ old('ssid') }}" maxlength="32" required class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                            </label>
                            <label class="block min-w-0">
                                <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Password Baru</span>
                                <input type="password" name="password" value="" minlength="8" maxlength="63" required autocomplete="new-password" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]">
                            </label>
                            <label class="block min-w-0">
                                <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Profil Parameter</span>
                                <select name="profile_id" class="h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                                    @foreach ($profiles as $profile)
                                        <option value="{{ $profile->id }}" @selected((string) old('profile_id') === (string) $profile->id)>
                                            {{ $profile->name }}
                                            @if ($profile->product_class) · {{ $profile->product_class }}@endif
                                            @if ($profile->pon_mode) · {{ strtoupper($profile->pon_mode) }}@endif
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                        <button type="submit" class="mt-4 inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]"
                            @disabled(in_array('set_wifi', $openTaskTypes, true))>
                            Kirim Perubahan WiFi
                        </button>
                        @error('ssid')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                        @error('password')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                        @error('profile_id')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                        @error('type')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </form>
                @endif
            @endif

            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] border-collapse text-left">
                        <thead class="bg-slate-100/80">
                            <tr>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Dibuat</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tipe</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ringkasan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Percobaan</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pemohon</th>
                                <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentTasks as $task)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-500">{{ $task->created_at->format('d M Y H:i:s') }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $taskTypeLabels[$task->type] ?? $task->type }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white {{ $task->status === 'verified' ? 'bg-emerald-600' : ($task->status === 'failed' ? 'bg-red-600' : 'bg-amber-600') }}">{{ $taskStatusLabels[$task->status] ?? $task->status }}</span></td>
                                    <td class="px-4 py-2.5 text-xs text-slate-600">
                                        @if ($task->safe_summary['ssid'] ?? null)
                                            SSID: <strong class="font-mono tabular-nums text-slate-900">{{ $task->safe_summary['ssid'] }}</strong>
                                        @else
                                            {{ $taskTypeLabels[$task->type] ?? $task->type }}
                                        @endif
                                        @if ($task->error_message)
                                            <small class="mt-1 block text-[11px] text-red-600" title="{{ $task->error_message }}">{{ $task->error_message }}</small>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ $task->attempts }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-600">{{ $task->requestedBy->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                        @if ($task->isOpen() && $canRunTask)
                                            <form method="POST" action="{{ route('device-tasks.cancel', $task) }}"
                                                onsubmit="return confirm('Batalkan task ini?')">
                                                @csrf
                                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-red-600 px-2 text-[11px] font-semibold text-white transition-colors duration-150 hover:bg-red-700">Batalkan</button>
                                            </form>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada task untuk perangkat ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
