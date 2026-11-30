<x-app-layout>
    @php
        $typeLabels = [
            'server' => 'Server', 'mikrotik' => 'MikroTik', 'olt' => 'OLT',
            'pon_port' => 'PON Port', 'odc' => 'ODC', 'odp' => 'ODP', 'ont' => 'ONT',
        ];
        $stats = $graph['stats'];
    @endphp

    <div class="space-y-4">
        <div class="mb-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Topologi PON</h2>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Node</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">{{ $stats['nodes'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Link</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">{{ $stats['links'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Node ONT</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-slate-900">{{ $stats['ont_nodes'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Belum Terhubung</p><p class="mt-2 font-mono text-xl font-bold tabular-nums text-red-600">{{ $stats['orphans'] }}</p><p class="mt-1 text-[11px] text-slate-400">node tanpa parent</p></div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[11px] text-slate-600" aria-label="Legenda">
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background:#16a34a"></i>Baik</span>
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background:#2563eb"></i>Overload</span>
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background:#d98916"></i>Warning</span>
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background:#d45263"></i>Kritis</span>
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm" style="background:#8a94a6"></i>Unknown</span>
                    <span class="text-slate-400">Garis beranimasi = online · animasi lambat = warning · putus-putus redup = offline</span>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    @if ($canManage)
                        <button type="button" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50 [&.active]:bg-slate-900 [&.active]:text-white" id="btn-add-node">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                            Tambah Item
                        </button>
                        <button type="button" class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-semibold text-slate-700 transition-colors duration-150 hover:bg-slate-50 [&.active]:bg-slate-900 [&.active]:text-white" id="btn-add-link">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            Tambah Kabel
                        </button>
                    @endif
                </div>
                <div id="topology-map" class="mt-3 h-[560px] w-full rounded-xl border border-slate-200 bg-slate-100 [&.is-picking]:cursor-crosshair"></div>
                <p id="topology-map-hint" class="mt-2 text-[11px] text-slate-500" hidden></p>
            </section>

            <aside class="min-w-0 space-y-4">
                <section class="rounded-2xl border border-slate-200 bg-white p-5" id="topo-empty-panel">
                    <h2 class="text-sm font-semibold text-slate-900">Detail</h2>
                    <p class="mt-2 text-[11px] text-slate-400">Pilih node dari peta untuk melihat detail{{ $canManage ? ' dan mengubahnya' : '' }}.</p>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5" id="topo-node-panel" hidden>
                    <div class="flex flex-wrap items-center justify-between gap-3 [&_.status-badge]:inline-flex [&_.status-badge]:items-center [&_.status-badge]:rounded-md [&_.status-badge]:px-2 [&_.status-badge]:py-0.5 [&_.status-badge]:text-[10px] [&_.status-badge]:font-semibold [&_.status-badge]:text-white [&_.status-active]:bg-emerald-600 [&_.status-inactive]:bg-red-600 [&_.status-unmapped]:bg-slate-600">
                        <h2 id="node-title">Node</h2>
                        <span class="status-badge" data-field="status"></span>
                    </div>

                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Identitas Node</h3>
                    <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                        <div><dt>Tipe</dt><dd data-field="type"></dd></div>
                        <div><dt>Kode</dt><dd data-field="code"></dd></div>
                        <div><dt>Teknologi</dt><dd data-field="technology"></dd></div>
                        <div><dt>Urutan</dt><dd data-field="sort"></dd></div>
                    </dl>

                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Lokasi</h3>
                    <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                        <div><dt>Latitude</dt><dd data-field="lat"></dd></div>
                        <div><dt>Longitude</dt><dd data-field="lng"></dd></div>
                        <div><dt>Sumber Koordinat</dt><dd data-field="coord-source"></dd></div>
                        <div><dt>Parent</dt><dd data-field="parent"></dd></div>
                    </dl>

                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ringkasan ONT</h3>
                    <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                        <div><dt>Total ONT</dt><dd data-field="ont-total"></dd></div>
                        <div><dt>Online</dt><dd data-field="ont-online"></dd></div>
                        <div><dt>Warning</dt><dd data-field="ont-warning"></dd></div>
                        <div><dt>Offline</dt><dd data-field="ont-offline"></dd></div>
                    </dl>

                    <div id="node-ont-block" hidden>
                        <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perangkat ONT</h3>
                        <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                            <div><dt>Serial</dt><dd data-field="ont-serial"></dd></div>
                            <div><dt>Pelanggan</dt><dd data-field="ont-customer"></dd></div>
                            <div><dt>RX Power</dt><dd data-field="ont-rx"></dd></div>
                            <div><dt>Status ACS</dt><dd data-field="ont-status"></dd></div>
                            <div><dt>Last Inform</dt><dd data-field="ont-inform"></dd></div>
                        </dl>
                        <a id="node-ont-link" href="{{ route('ont-devices.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Buka detail ONT</a>
                    </div>

                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Port</h3>
                    <ul id="node-ports" class="mt-3 space-y-1 [&>li]:rounded-lg [&>li]:border [&>li]:border-slate-200 [&>li]:bg-slate-50 [&>li]:px-3 [&>li]:py-2 [&>li]:font-mono [&>li]:text-[11px] [&>li]:tabular-nums [&>li]:text-slate-700 [&>li.ont-muted]:border-transparent [&>li.ont-muted]:bg-transparent [&>li.ont-muted]:text-slate-400"></ul>

                    <button type="button" id="node-edit-link" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]" hidden>Edit kabel masuk</button>

                    @if ($canManage)
                        <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ubah node</h3>
                        <form method="POST" id="form-node-edit" class="mt-3 space-y-3">
                            @csrf
                            @method('PATCH')
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="text" name="name" id="edit-name" required maxlength="255"></label>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="text" name="code" id="edit-code" maxlength="50"></label>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Teknologi
                                <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="technology" id="edit-technology">
                                    @foreach ($technologies as $technology)
                                        <option value="{{ $technology }}">{{ strtoupper($technology) }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Parent<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="parent_id" id="edit-parent"></select></label>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Latitude<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="latitude" id="edit-lat" step="any" min="-90" max="90"></label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Longitude<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="longitude" id="edit-lng" step="any" min="-180" max="180"></label>
                            </div>
                            <button type="button" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline" data-pick="edit">Ambil koordinat dari peta</button>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Urutan<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="sort_order" id="edit-sort" min="0" max="100000"></label>
                            <label class="flex min-h-[44px] items-center gap-2 text-xs text-slate-700"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" id="edit-active" class="h-4 w-4 rounded border-slate-300 text-[#026FAF] focus:ring-[#026FAF]"> Aktif</label>
                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Node</button>
                        </form>

                        <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tambah port</h3>
                        <form method="POST" id="form-port" class="mt-3 space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nomor<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="port_number" min="1" max="999" required></label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tipe
                                    <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="port_type">
                                        @foreach ($portTypes as $portType)
                                            <option value="{{ $portType }}">{{ $portType }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kapasitas<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="capacity" min="1" max="1024"></label>
                            </div>
                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Tambah Port</button>
                        </form>
                    @endif
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5" id="topo-link-panel" hidden>
                    <div class="flex flex-wrap items-center justify-between gap-3 [&_.status-badge]:inline-flex [&_.status-badge]:items-center [&_.status-badge]:rounded-md [&_.status-badge]:px-2 [&_.status-badge]:py-0.5 [&_.status-badge]:text-[10px] [&_.status-badge]:font-semibold [&_.status-badge]:text-white [&_.status-active]:bg-emerald-600 [&_.status-inactive]:bg-red-600 [&_.status-unmapped]:bg-slate-600">
                        <h2 class="text-sm font-semibold text-slate-900">Kabel</h2>
                        <span class="status-badge" data-field="link-status"></span>
                    </div>

                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Identitas Kabel</h3>
                    <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                        <div><dt>Jenis Kabel</dt><dd data-field="link-type"></dd></div>
                        <div><dt>Dari</dt><dd data-field="link-from"></dd></div>
                        <div><dt>Ke</dt><dd data-field="link-to"></dd></div>
                        <div><dt>Port Asal</dt><dd data-field="link-from-port"></dd></div>
                        <div><dt>Port Tujuan</dt><dd data-field="link-to-port"></dd></div>
                    </dl>

                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pengukuran</h3>
                    <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                        <div><dt>Panjang Kabel (otomatis)</dt><dd data-field="link-recorded-length"></dd></div>
                        <div><dt>Redaman Ukur</dt><dd data-field="link-measured-text"></dd></div>
                        <div><dt>Redaman Hitung</dt><dd data-field="link-calculated-text"></dd></div>
                    </dl>
                    <p class="mt-2 text-[11px] text-slate-400">Panjang kabel dihitung otomatis dari skala peta dan mengikuti posisi node maupun waypoint terbaru.</p>

                    <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kualitas &amp; Pelanggan</h3>
                    <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                        <div><dt>Kualitas RX</dt><dd data-field="link-quality"></dd></div>
                        <div><dt>Status ACS</dt><dd data-field="link-acs"></dd></div>
                        <div><dt>ONT Hilir</dt><dd data-field="link-summary"></dd></div>
                    </dl>

                    @if ($canManage)
                        <form method="POST" id="form-link" class="mt-3 space-y-3">
                            @csrf
                            @method('PATCH')
                            <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ubah Kabel</h3>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jenis Kabel
                                <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="cable_type" id="link-type-select">
                                    <option value="">(belum ditentukan)</option>
                                    @foreach ($cableTypes as $cableKey => $cableLabel)
                                        <option value="{{ $cableKey }}">{{ $cableLabel }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Port asal<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="from_port_id" id="link-from-port"></select></label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Port tujuan<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="to_port_id" id="link-to-port"></select></label>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status
                                    <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="status" id="link-status">
                                        @foreach ($linkStatuses as $linkStatus)
                                            <option value="{{ $linkStatus }}">{{ $linkStatus }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Redaman ukur (dB)<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="measured_attenuation_db" id="link-measured" step="any" min="0" max="100"></label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Redaman hitung (dB)<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="calculated_attenuation_db" id="link-calculated" step="any" min="0" max="100"></label>
                            </div>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Waypoint (JSON [[lat,lng],...])
                                <textarea class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="path_coordinates" id="link-path" rows="4" spellcheck="false"></textarea>
                            </label>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <button type="button" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline" id="waypoint-toggle">Tambah waypoint dari peta</button>
                                <button type="button" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline" id="waypoint-undo">Hapus titik terakhir</button>
                                <button type="button" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline" id="waypoint-clear">Kosongkan</button>
                            </div>
                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Kabel</button>
                        </form>
                    @else
                        <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                            <div><dt>Jumlah waypoint</dt><dd data-field="link-waypoints"></dd></div>
                        </dl>
                    @endif
                </section>

                @if ($canManage)
                    <section class="rounded-2xl border border-slate-200 bg-white p-5" id="topo-create-panel" hidden>
                        <h2 class="text-sm font-semibold text-slate-900">Tambah Node</h2>
                        <form method="POST" action="{{ route('network.nodes.store') }}" class="mt-3 space-y-3" id="form-node-create">
                            @csrf
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tipe
                                <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="type" id="create-type" required>
                                    @foreach ($nodeTypes as $nodeType)
                                        <option value="{{ $nodeType }}">{{ $typeLabels[$nodeType] }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Parent<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="parent_id" id="create-parent"></select></label>
                            <label id="create-ont-wrap" hidden>Perangkat ONT
                                <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="ont_device_id" id="create-ont">
                                    <option value="">Pilih ONT...</option>
                                    @foreach ($ontOptions as $option)
                                        <option value="{{ $option['id'] }}">{{ $option['label'] }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="text" name="name" id="create-name" required maxlength="255"></label>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="text" name="code" maxlength="50"></label>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Teknologi
                                <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="technology">
                                    @foreach ($technologies as $technology)
                                        <option value="{{ $technology }}" @selected($technology === 'unknown')>{{ strtoupper($technology) }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Latitude<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="latitude" id="create-lat" step="any" min="-90" max="90"></label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Longitude<input class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" type="number" name="longitude" id="create-lng" step="any" min="-180" max="180"></label>
                            </div>
                            <button type="button" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline" data-pick="create">Ambil koordinat dari peta</button>
                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Tambah Node</button>
                        </form>
                    </section>

                    <section class="rounded-2xl border border-slate-200 bg-white p-5" id="topo-cable-panel" hidden>
                        <div class="flex flex-wrap items-center justify-between gap-3 [&_.status-badge]:inline-flex [&_.status-badge]:items-center [&_.status-badge]:rounded-md [&_.status-badge]:px-2 [&_.status-badge]:py-0.5 [&_.status-badge]:text-[10px] [&_.status-badge]:font-semibold [&_.status-badge]:text-white [&_.status-active]:bg-emerald-600 [&_.status-inactive]:bg-red-600 [&_.status-unmapped]:bg-slate-600"><h2 class="text-sm font-semibold text-slate-900">Tambah Kabel</h2></div>

                        <form method="POST" action="{{ route('network.links.store') }}" class="mt-3 space-y-3" id="form-cable-create">
                            @csrf

                            <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">1. Pilih Jenis Kabel</h3>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jenis Kabel
                                <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="cable_type" id="cable-type" required>
                                    <option value="">(pilih jenis kabel)</option>
                                    @foreach ($cableTypes as $cableKey => $cableLabel)
                                        <option value="{{ $cableKey }}">{{ $cableLabel }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">2. Tentukan Titik Kabel</h3>
                            <p class="mt-2 text-[11px] text-slate-400">Klik pada peta untuk menambahkan titik jalur kabel, atau klik node untuk menyambungkan ke node tersebut.</p>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Node asal<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="from_node_id" id="cable-from-node"><option value="">(Bebas)</option></select></label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Node tujuan<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="to_node_id" id="cable-to-node"><option value="">(Bebas)</option></select></label>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Port asal<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="from_port_id" id="cable-from-port"></select></label>
                                <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Port tujuan<select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="to_port_id" id="cable-to-port"></select></label>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <button type="button" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline" id="cable-waypoint-undo">Hapus titik terakhir</button>
                                <button type="button" class="inline-flex min-h-[44px] items-center text-[11px] font-medium text-[#026FAF] hover:underline" id="cable-waypoint-clear">Kosongkan</button>
                            </div>
                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Waypoint (JSON [[lat,lng],...])
                                <textarea class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs tabular-nums text-slate-900 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="path_coordinates" id="cable-path" rows="3" spellcheck="false"></textarea>
                            </label>

                            <h3 class="mt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">3. Panjang Kabel (otomatis)</h3>
                            <dl class="mt-3 space-y-3 text-xs [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-4 [&>div>dt]:shrink-0 [&>div>dt]:text-slate-500 [&>div>dd]:min-w-0 [&>div>dd]:break-all [&>div>dd]:text-right [&>div>dd]:font-mono [&>div>dd]:tabular-nums [&>div>dd]:text-slate-900">
                                <div><dt>Perkiraan panjang dari peta</dt><dd data-field="cable-map-length">-</dd></div>
                            </dl>
                            <p class="mt-2 text-[11px] text-slate-400">Tidak ada kolom isian panjang. Nilai dihitung dari skala peta dan disimpan otomatis.</p>

                            <label class="mt-3 block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status
                                <select class="mt-1 h-11 w-full rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none transition-colors duration-150 focus:border-[#026FAF]" name="status" id="cable-status">
                                    @foreach ($linkStatuses as $linkStatus)
                                        <option value="{{ $linkStatus }}">{{ $linkStatus }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Simpan Kabel</button>
                        </form>
                    </section>
                @endif
            </aside>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.L) { return; }

            const graph = @json($graph);
            const canManage = @json($canManage);
            const focusId = @json($focusId);
            const routes = {
                nodeUpdate: @json(route('network.nodes.update', ['node' => '__ID__'])),
                portStore: @json(route('network.nodes.ports.store', ['node' => '__ID__'])),
                linkUpdate: @json(route('network.links.update', ['link' => '__ID__'])),
                linkStore: @json(route('network.links.store')),
            };
            const TYPE_LABEL = { server: 'Server', mikrotik: 'MikroTik', olt: 'OLT', pon_port: 'PON Port', odc: 'ODC', odp: 'ODP', ont: 'ONT' };
            const CABLE_TYPE_LABEL = @json($cableTypes);
            const TYPE_COLOR = { server: '#1e40af', mikrotik: '#7c3aed', olt: '#0d9488', pon_port: '#026faf', odc: '#b45309', odp: '#c2410c', ont: '#2563eb' };
            const QUALITY_COLOR = { good: '#16a34a', overload: '#2563eb', warning: '#d98916', critical: '#d45263', unknown: '#8a94a6' };
            const QUALITY_LABEL = { good: 'Baik', overload: 'Overload', warning: 'Warning', critical: 'Kritis', unknown: 'Unknown' };
            const STATUS_LABEL = { online: 'Online', warning: 'Warning', offline: 'Offline', unknown: 'Unknown', missing: 'Missing' };

            const TYPE_ICONS = {
                server: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>',
                mikrotik: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M4 17l6-6-6-6"/><path d="M12 19h8"/></svg>',
                olt: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
                pon_port: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>',
                odc: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
                odp: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
                ont: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
            };

            const nodesById = new Map(graph.nodes.map(function (n) { return [n.id, n]; }));
            const linksById = new Map(graph.links.map(function (l) { return [l.id, l]; }));
            const linkByTo = new Map(graph.links.map(function (l) { return [l.to_node_id, l]; }));
            const $ = function (id) { return document.getElementById(id); };

            function el(tag, text, className) {
                const node = document.createElement(tag);
                if (text !== null && text !== undefined) { node.textContent = text; }
                if (className) { node.className = className; }
                return node;
            }
            function coords(node) {
                if (!node || node.latitude === null || node.longitude === null) { return null; }
                return [node.latitude, node.longitude];
            }
            function fmtRx(ont) {
                return ont.rx_power_dbm === null ? 'Tidak valid' : ont.rx_power_dbm.toFixed(2) + ' dBm (' + (QUALITY_LABEL[ont.quality] || ont.quality) + ')';
            }
            function summaryText(s) {
                if (!s.ont_total) { return 'Tidak ada ONT di bawah node ini'; }
                return s.ont_total + ' ONT: ' + s.online + ' online, ' + s.warning + ' warning, ' + s.offline + ' offline, ' + s.unknown + ' unknown';
            }
            function setField(root, name, text) {
                const target = root.querySelector('[data-field="' + name + '"]');
                if (target) { target.textContent = text; }
            }
            function setBadge(root, name, text, className) {
                const target = root.querySelector('[data-field="' + name + '"]');
                if (!target) { return; }
                target.textContent = text;
                target.className = 'status-badge ' + className;
            }
            function linkPathPoints(link, from, to) {
                const path = link.path || [];
                const points = path.slice();
                const a = from ? coords(from) : (points.length ? points[0] : null);
                const b = to ? coords(to) : (points.length ? points[points.length - 1] : null);
                if (!a || !b) { return null; }
                if (from) { points.unshift(a); }
                if (to) { points.push(b); }
                return points.length >= 2 ? points : null;
            }
            function measureMeters(points) {
                if (!points || points.length < 2) { return null; }
                let total = 0;
                for (let i = 1; i < points.length; i++) {
                    total += map.distance(points[i - 1], points[i]);
                }
                return total;
            }
            function fmtMeters(value) {
                if (value === null || value === undefined || isNaN(value)) { return '-'; }
                if (value < 1000) { return Math.round(value) + ' m'; }
                return (value / 1000).toFixed(2).replace('.', ',') + ' km';
            }
            function portText(node, portId) {
                if (!node || !portId) { return '-'; }
                const port = (node.ports || []).find(function (p) { return p.id === portId; });
                return port ? port.port_type + ' ' + port.port_number : '#' + portId;
            }

            const map = L.map('topology-map', { zoomControl: true }).setView([-6.95, 109.935], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);
            const cableLayer = L.layerGroup().addTo(map);
            const nodeLayer = L.layerGroup().addTo(map);
            const previewLayer = L.layerGroup().addTo(map);
            const markers = new Map();
            const cableLines = new Map();

            function nodeTooltip(node) {
                const box = el('div');
                box.append(el('strong', (TYPE_LABEL[node.type] || node.type) + ' · ' + node.name));
                if (node.ont) {
                    box.append(el('div', 'Pelanggan: ' + (node.ont.customer_name || 'belum dipetakan')));
                    box.append(el('div', 'RX: ' + fmtRx(node.ont)));
                    box.append(el('div', 'Status: ' + (STATUS_LABEL[node.ont.status] || node.ont.status)));
                    box.append(el('div', 'Last inform: ' + (node.ont.last_inform_human || '-')));
                } else if (node.summary.ont_total > 0) {
                    box.append(el('div', summaryText(node.summary)));
                }
                return box;
            }
            function linkTooltip(link, from, to) {
                const box = el('div');
                const fromName = from ? from.name : 'Bebas';
                const toName = to ? to.name : 'Bebas';
                box.append(el('strong', fromName + ' → ' + toName));
                box.append(el('div', 'RX terburuk: ' + (QUALITY_LABEL[link.quality] || link.quality)));
                box.append(el('div', 'Status ACS: ' + (STATUS_LABEL[link.acs_status] || link.acs_status)));
                box.append(el('div', summaryText(link.summary)));
                if (to && to.ont) {
                    box.append(el('div', 'Pelanggan: ' + (to.ont.customer_name || 'belum dipetakan')));
                    box.append(el('div', 'Last inform: ' + (to.ont.last_inform_human || '-')));
                }
                return box;
            }

            const bounds = [];

            graph.links.forEach(function (link) {
                const from = nodesById.get(link.from_node_id);
                const to = nodesById.get(link.to_node_id);
                const a = from ? coords(from) : (link.path && link.path.length ? link.path[0] : null);
                const b = to ? coords(to) : (link.path && link.path.length ? link.path[link.path.length - 1] : null);
                if (!a || !b) { return; }
                const points = [a].concat(link.path, [b]);
                const status = link.acs_status;
                const color = QUALITY_COLOR[link.quality] || QUALITY_COLOR.unknown;
                const base = L.polyline(points, {
                    color: color,
                    weight: 4,
                    opacity: status === 'offline' ? 0.45 : 0.9,
                    dashArray: status === 'offline' ? '6 8' : null,
                    className: 'cable cable-' + status + (link.status === 'inactive' ? ' cable-inactive' : ''),
                }).addTo(cableLayer);
                base.bindTooltip(linkTooltip(link, from, to), { sticky: true });
                base.on('click', function () { selectLink(link.id); });
                cableLines.set(link.id, { base: base, link: link, from: from, to: to });
                if (status === 'online' || status === 'warning') {
                    L.polyline(points, {
                        color: '#ffffff',
                        weight: 2,
                        opacity: 0.85,
                        dashArray: '2 12',
                        interactive: false,
                        className: 'cable-flow cable-flow-' + status,
                    }).addTo(cableLayer);
                }
            });

            graph.nodes.forEach(function (node) {
                const position = coords(node);
                if (!position) { return; }
                bounds.push(position);
                const color = TYPE_COLOR[node.type] || '#475569';
                const iconHtml = '<div class="topo-node-icon" style="background:' + color + '">' + (TYPE_ICONS[node.type] || TYPE_ICONS.ont) + '</div>';
                const icon = L.divIcon({
                    className: 'topo-div-icon',
                    html: iconHtml,
                    iconSize: [32, 32],
                    iconAnchor: [16, 16],
                });
                const marker = L.marker(position, { icon: icon, draggable: canManage }).addTo(nodeLayer);
                marker.bindTooltip(nodeTooltip(node), { direction: 'top' });
                marker.on('click', function () {
                    if (cableMode) {
                        handleCableNodeClick(node.id);
                        return;
                    }
                    selectNode(node.id);
                });
                if (canManage) {
                    marker.on('dragend', function (e) {
                        const ll = e.target.getLatLng();
                        updateNodePosition(node.id, ll.lat, ll.lng);
                    });
                }
                markers.set(node.id, marker);
            });

            if (bounds.length) { map.fitBounds(bounds, { padding: [30, 30], maxZoom: 17 }); }

            let selectedNodeId = null;
            let selectedLinkId = null;
            let pickTarget = null;
            let waypointMode = false;
            let waypoints = [];
            let addNodeMode = false;
            let cableMode = false;
            let cableWaypoints = [];
            let cableFromNodeId = null;
            let cableToNodeId = null;

            function showPanel(which) {
                $('topo-empty-panel').hidden = which !== 'empty';
                $('topo-node-panel').hidden = which !== 'node';
                $('topo-link-panel').hidden = which !== 'link';
                $('topo-create-panel').hidden = which !== 'create';
                $('topo-cable-panel').hidden = which !== 'cable';
            }
            function fillParentSelect(select, type, excludeId, selectedId) {
                if (!select) { return; }
                const allowed = graph.allowedParents[type] || [];
                select.innerHTML = '';
                const empty = document.createElement('option');
                empty.value = '';
                empty.textContent = allowed.length ? '(tanpa parent)' : '(tipe ini adalah akar)';
                select.append(empty);
                graph.nodes.forEach(function (candidate) {
                    if (candidate.id === excludeId || allowed.indexOf(candidate.type) === -1) { return; }
                    const option = document.createElement('option');
                    option.value = String(candidate.id);
                    option.textContent = (TYPE_LABEL[candidate.type] || candidate.type) + ' · ' + candidate.name;
                    if (candidate.id === selectedId) { option.selected = true; }
                    select.append(option);
                });
                select.disabled = allowed.length === 0;
            }
            function fillPortSelect(select, node, selectedId) {
                if (!select) { return; }
                select.innerHTML = '';
                const none = document.createElement('option');
                none.value = '';
                none.textContent = '(tidak ditentukan)';
                select.append(none);
                (node ? node.ports : []).forEach(function (port) {
                    const option = document.createElement('option');
                    option.value = String(port.id);
                    option.textContent = port.port_type + ' ' + port.port_number;
                    if (port.id === selectedId) { option.selected = true; }
                    select.append(option);
                });
            }
            function fillCableNodeSelect(select, excludeId) {
                if (!select) { return; }
                select.innerHTML = '';
                const none = document.createElement('option');
                none.value = '';
                none.textContent = '(Bebas)';
                select.append(none);
                graph.nodes.forEach(function (node) {
                    if (node.id === excludeId) { return; }
                    const option = document.createElement('option');
                    option.value = String(node.id);
                    option.textContent = (TYPE_LABEL[node.type] || node.type) + ' · ' + node.name;
                    select.append(option);
                });
            }

            function selectNode(id) {
                const node = nodesById.get(id);
                if (!node) { return; }
                selectedNodeId = id;
                selectedLinkId = null;
                stopWaypointMode();
                stopAddNodeMode();
                stopCableMode();
                const panel = $('topo-node-panel');
                showPanel('node');
                $('node-title').textContent = (TYPE_LABEL[node.type] || node.type) + ' · ' + node.name;
                setBadge(panel, 'status', node.is_active ? 'Aktif' : 'Nonaktif', node.is_active ? 'status-active' : 'status-inactive');
                setField(panel, 'type', TYPE_LABEL[node.type] || node.type);
                setField(panel, 'code', node.code || '-');
                setField(panel, 'technology', String(node.technology).toUpperCase());
                setField(panel, 'sort', String(node.sort_order));
                setField(panel, 'lat', node.latitude === null ? '-' : Number(node.latitude).toFixed(7));
                setField(panel, 'lng', node.longitude === null ? '-' : Number(node.longitude).toFixed(7));
                setField(panel, 'coord-source', node.own_coordinates ? 'Diatur manual di peta' : 'Diwarisi dari koordinat pelanggan');
                const parent = node.parent_id ? nodesById.get(node.parent_id) : null;
                setField(panel, 'parent', parent ? (TYPE_LABEL[parent.type] + ' · ' + parent.name) : 'Belum terhubung');
                setField(panel, 'ont-total', String(node.summary.ont_total));
                setField(panel, 'ont-online', String(node.summary.online));
                setField(panel, 'ont-warning', String(node.summary.warning));
                setField(panel, 'ont-offline', String(node.summary.offline));

                $('node-ont-block').hidden = !node.ont;
                if (node.ont) {
                    setField(panel, 'ont-serial', node.ont.serial_number || '-');
                    setField(panel, 'ont-customer', node.ont.customer_name ? node.ont.customer_name + ' (' + node.ont.customer_code + ')' : 'Belum dipetakan');
                    setField(panel, 'ont-rx', fmtRx(node.ont));
                    setField(panel, 'ont-status', STATUS_LABEL[node.ont.status] || node.ont.status);
                    setField(panel, 'ont-inform', node.ont.last_inform_human || '-');
                    $('node-ont-link').href = node.ont.url;
                }

                const portList = $('node-ports');
                portList.innerHTML = '';
                if (!node.ports.length) { portList.append(el('li', 'Belum ada port.', 'ont-muted')); }
                node.ports.forEach(function (port) {
                    portList.append(el('li', port.port_type + ' ' + port.port_number + (port.capacity ? ' · kapasitas ' + port.capacity : '')));
                });

                const incoming = linkByTo.get(id);
                const editLinkButton = $('node-edit-link');
                editLinkButton.hidden = !incoming;
                editLinkButton.onclick = incoming ? function () { selectLink(incoming.id); } : null;

                if (canManage) {
                    $('form-node-edit').action = routes.nodeUpdate.replace('__ID__', String(id));
                    $('edit-name').value = node.name;
                    $('edit-code').value = node.code || '';
                    $('edit-technology').value = node.technology;
                    $('edit-lat').value = node.own_coordinates ? node.latitude : '';
                    $('edit-lng').value = node.own_coordinates ? node.longitude : '';
                    $('edit-sort').value = node.sort_order;
                    $('edit-active').checked = node.is_active;
                    fillParentSelect($('edit-parent'), node.type, node.id, node.parent_id);
                    $('form-port').action = routes.portStore.replace('__ID__', String(id));
                }

                const marker = markers.get(id);
                if (marker) { map.flyTo(marker.getLatLng(), Math.max(map.getZoom(), 16), { duration: 0.6 }); }
            }

            function selectLink(id) {
                const link = linksById.get(id);
                if (!link) { return; }
                selectedLinkId = id;
                selectedNodeId = null;
                stopWaypointMode();
                stopAddNodeMode();
                stopCableMode();
                const from = nodesById.get(link.from_node_id);
                const to = nodesById.get(link.to_node_id);
                const panel = $('topo-link-panel');
                showPanel('link');
                setBadge(
                    panel,
                    'link-status',
                    link.status === 'active' ? 'Aktif' : (link.status === 'inactive' ? 'Nonaktif' : 'Unknown'),
                    link.status === 'active' ? 'status-active' : (link.status === 'inactive' ? 'status-inactive' : 'status-unmapped')
                );
                setField(panel, 'link-type', CABLE_TYPE_LABEL[link.cable_type] || 'Belum ditentukan');
                setField(panel, 'link-from', from ? (TYPE_LABEL[from.type] + ' · ' + from.name) : 'Bebas');
                setField(panel, 'link-to', to ? (TYPE_LABEL[to.type] + ' · ' + to.name) : 'Bebas');
                setField(panel, 'link-from-port', portText(from, link.from_port_id));
                setField(panel, 'link-to-port', portText(to, link.to_port_id));
                const mapMeters = measureMeters(linkPathPoints(link, from, to));
                setField(
                    panel,
                    'link-recorded-length',
                    link.cable_length_m === null ? 'Belum dapat dihitung' : fmtMeters(link.cable_length_m)
                );
                setField(panel, 'link-measured-text', link.measured_attenuation_db === null ? '-' : Number(link.measured_attenuation_db).toFixed(2) + ' dB');
                setField(panel, 'link-calculated-text', link.calculated_attenuation_db === null ? '-' : Number(link.calculated_attenuation_db).toFixed(2) + ' dB');
                setField(panel, 'link-quality', QUALITY_LABEL[link.quality] || link.quality);
                setField(panel, 'link-acs', STATUS_LABEL[link.acs_status] || link.acs_status);
                setField(panel, 'link-summary', summaryText(link.summary));

                if (canManage) {
                    $('form-link').action = routes.linkUpdate.replace('__ID__', String(id));
                    $('link-type-select').value = link.cable_type || '';
                    fillPortSelect($('link-from-port'), from, link.from_port_id);
                    fillPortSelect($('link-to-port'), to, link.to_port_id);
                    $('link-measured').value = link.measured_attenuation_db === null ? '' : link.measured_attenuation_db;
                    $('link-calculated').value = link.calculated_attenuation_db === null ? '' : link.calculated_attenuation_db;
                    $('link-status').value = link.status;
                    waypoints = link.path.slice();
                    syncWaypoints();
                } else {
                    setField(panel, 'link-waypoints', String(link.path.length));
                }
            }

            function syncWaypoints() {
                const area = $('link-path');
                if (area) { area.value = waypoints.length ? JSON.stringify(waypoints) : ''; }
                drawPreview();
            }
            function drawPreview() {
                previewLayer.clearLayers();
                const link = selectedLinkId ? linksById.get(selectedLinkId) : null;
                if (!link) { return; }
                const from = nodesById.get(link.from_node_id);
                const to = nodesById.get(link.to_node_id);
                const a = from ? coords(from) : (link.path && link.path.length ? link.path[0] : null);
                const b = to ? coords(to) : (link.path && link.path.length ? link.path[link.path.length - 1] : null);
                if (!a || !b) { return; }
                L.polyline([a].concat(waypoints, [b]), { color: '#1d4ed8', weight: 2, dashArray: '4 6', interactive: false }).addTo(previewLayer);
                waypoints.forEach(function (point) {
                    L.circleMarker(point, { radius: 4, color: '#1d4ed8', fillColor: '#ffffff', fillOpacity: 1, interactive: false }).addTo(previewLayer);
                });
            }
            function setHint(text) {
                const hint = $('topology-map-hint');
                hint.hidden = !text;
                hint.textContent = text || '';
            }
            function stopWaypointMode() {
                waypointMode = false;
                pickTarget = null;
                const toggle = $('waypoint-toggle');
                if (toggle) { toggle.textContent = 'Tambah waypoint dari peta'; }
                setHint('');
                map.getContainer().classList.remove('is-picking');
            }
            function stopAddNodeMode() {
                addNodeMode = false;
                const btn = $('btn-add-node');
                if (btn) { btn.classList.remove('active'); }
                setHint('');
                map.getContainer().classList.remove('is-picking');
            }
            function stopCableMode() {
                cableMode = false;
                cableWaypoints = [];
                cableFromNodeId = null;
                cableToNodeId = null;
                const btn = $('btn-add-link');
                if (btn) { btn.classList.remove('active'); }
                setHint('');
                map.getContainer().classList.remove('is-picking');
                previewLayer.clearLayers();
            }

            function startAddNodeMode() {
                stopCableMode();
                stopWaypointMode();
                addNodeMode = true;
                const btn = $('btn-add-node');
                if (btn) { btn.classList.add('active'); }
                map.getContainer().classList.add('is-picking');
                setHint('Klik pada peta untuk menempatkan node baru.');
                showPanel('create');
                $('create-lat').value = '';
                $('create-lng').value = '';
                $('create-name').value = '';
                $('create-code').value = '';
                refreshCreateForm();
            }

            function startCableMode() {
                stopAddNodeMode();
                stopWaypointMode();
                cableMode = false;
                cableWaypoints = [];
                cableFromNodeId = null;
                cableToNodeId = null;
                const btn = $('btn-add-link');
                if (btn) { btn.classList.add('active'); }
                showPanel('cable');
                fillCableNodeSelect($('cable-from-node'), null);
                fillCableNodeSelect($('cable-to-node'), null);
                $('cable-from-port').innerHTML = '<option value="">(tidak ditentukan)</option>';
                $('cable-to-port').innerHTML = '<option value="">(tidak ditentukan)</option>';
                $('cable-type').value = '';
                $('cable-status').value = 'unknown';
                $('cable-path').value = '';
                setCableMapLength(null);
                map.getContainer().classList.add('is-picking');
                setHint('Pilih jenis kabel terlebih dahulu pada panel di samping.');
            }

            function activateCableMode() {
                cableMode = true;
                setHint('Klik pada peta untuk menambahkan titik kabel, atau klik node untuk menyambungkan.');
            }

            function setCableMapLength(meters) {
                const field = document.querySelector('#topo-cable-panel [data-field="cable-map-length"]');
                if (field) { field.textContent = fmtMeters(meters); }
            }

            function handleCableNodeClick(nodeId) {
                const node = nodesById.get(nodeId);
                if (!node) { return; }
                if (cableFromNodeId === null) {
                    cableFromNodeId = nodeId;
                    $('cable-from-node').value = String(nodeId);
                    fillPortSelect($('cable-from-port'), node, null);
                    fillCableNodeSelect($('cable-to-node'), nodeId);
                    setHint('Node asal dipilih. Klik node tujuan atau tambah titik kabel di peta.');
                } else if (cableToNodeId === null && nodeId !== cableFromNodeId) {
                    cableToNodeId = nodeId;
                    $('cable-to-node').value = String(nodeId);
                    fillPortSelect($('cable-to-port'), node, null);
                    setHint('Node tujuan dipilih. Tambah titik kabel di peta atau simpan langsung.');
                } else {
                    setHint('Klik node asal atau tujuan untuk mengubah, atau tambah titik kabel di peta.');
                }
                drawCablePreview();
            }

            function drawCablePreview() {
                previewLayer.clearLayers();
                const points = cableWaypoints.slice();
                if (cableFromNodeId !== null) {
                    const a = coords(nodesById.get(cableFromNodeId));
                    if (a) { points.unshift(a); }
                }
                if (cableToNodeId !== null) {
                    const b = coords(nodesById.get(cableToNodeId));
                    if (b) { points.push(b); }
                }
                setCableMapLength(measureMeters(points));
                if (points.length < 2) { return; }
                L.polyline(points, { color: '#1d4ed8', weight: 3, dashArray: '6 4', interactive: false }).addTo(previewLayer);
                cableWaypoints.forEach(function (point) {
                    L.circleMarker(point, { radius: 5, color: '#1d4ed8', fillColor: '#ffffff', fillOpacity: 1, interactive: false }).addTo(previewLayer);
                });
            }

            function updateNodePosition(nodeId, lat, lng) {
                const node = nodesById.get(nodeId);
                if (!node) { return; }
                const formData = new FormData();
                formData.append('_method', 'PATCH');
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                formData.append('name', node.name);
                formData.append('code', node.code || '');
                formData.append('technology', node.technology);
                formData.append('latitude', lat);
                formData.append('longitude', lng);
                formData.append('sort_order', node.sort_order);
                formData.append('is_active', node.is_active ? '1' : '0');
                if (node.parent_id) { formData.append('parent_id', node.parent_id); }

                fetch(routes.nodeUpdate.replace('__ID__', String(nodeId)), {
                    method: 'POST',
                    body: formData,
                }).then(function (response) {
                    if (response.ok) {
                        node.latitude = lat;
                        node.longitude = lng;
                        node.own_coordinates = true;
                        redrawConnectedCables(nodeId);
                        setHint('Posisi node diperbarui.');
                        setTimeout(function () { setHint(''); }, 2000);
                    } else {
                        setHint('Gagal memperbarui posisi node.');
                        setTimeout(function () { setHint(''); }, 3000);
                        if (markers.has(nodeId)) {
                            const marker = markers.get(nodeId);
                            marker.setLatLng([node.latitude, node.longitude]);
                        }
                    }
                });
            }

            function redrawConnectedCables(nodeId) {
                cableLines.forEach(function (entry, linkId) {
                    const link = entry.link;
                    const from = nodesById.get(link.from_node_id);
                    const to = nodesById.get(link.to_node_id);
                    const a = from ? coords(from) : (link.path && link.path.length ? link.path[0] : null);
                    const b = to ? coords(to) : (link.path && link.path.length ? link.path[link.path.length - 1] : null);
                    if (!a || !b) { return; }
                    const points = [a].concat(link.path, [b]);
                    entry.base.setLatLngs(points);
                });
            }

            map.on('click', function (event) {
                const lat = Number(event.latlng.lat.toFixed(7));
                const lng = Number(event.latlng.lng.toFixed(7));
                if (addNodeMode) {
                    $('create-lat').value = lat;
                    $('create-lng').value = lng;
                    setHint('Koordinat diisi. Lengkapi detail node lalu klik "Tambah Node".');
                    return;
                }
                if (cableMode) {
                    cableWaypoints.push([lat, lng]);
                    $('cable-path').value = JSON.stringify(cableWaypoints);
                    drawCablePreview();
                    return;
                }
                if (pickTarget) {
                    $(pickTarget + '-lat').value = lat;
                    $(pickTarget + '-lng').value = lng;
                    stopWaypointMode();
                    return;
                }
                if (waypointMode) {
                    waypoints.push([lat, lng]);
                    syncWaypoints();
                }
            });

            document.querySelectorAll('[data-pick]').forEach(function (button) {
                button.addEventListener('click', function () {
                    stopWaypointMode();
                    pickTarget = button.getAttribute('data-pick');
                    map.getContainer().classList.add('is-picking');
                    setHint('Klik pada peta untuk mengisi koordinat.');
                });
            });

            if (canManage) {
                $('btn-add-node').addEventListener('click', function () {
                    if (addNodeMode) { stopAddNodeMode(); return; }
                    startAddNodeMode();
                });
                $('btn-add-link').addEventListener('click', function () {
                    if (cableMode) { stopCableMode(); return; }
                    startCableMode();
                });

                $('waypoint-toggle').addEventListener('click', function () {
                    if (waypointMode) { stopWaypointMode(); return; }
                    waypointMode = true;
                    this.textContent = 'Selesai menambah waypoint';
                    map.getContainer().classList.add('is-picking');
                    setHint('Klik pada peta untuk menambah waypoint sesuai jalur kabel.');
                });
                $('waypoint-undo').addEventListener('click', function () { waypoints.pop(); syncWaypoints(); });
                $('waypoint-clear').addEventListener('click', function () { waypoints = []; syncWaypoints(); });
                $('link-path').addEventListener('input', function () {
                    try {
                        const parsed = JSON.parse(this.value || '[]');
                        if (Array.isArray(parsed)) { waypoints = parsed; drawPreview(); }
                    } catch (error) { /* biarkan; validasi dilakukan server */ }
                });

                $('cable-waypoint-undo').addEventListener('click', function () {
                    cableWaypoints.pop();
                    $('cable-path').value = cableWaypoints.length ? JSON.stringify(cableWaypoints) : '';
                    drawCablePreview();
                });
                $('cable-waypoint-clear').addEventListener('click', function () {
                    cableWaypoints = [];
                    $('cable-path').value = '';
                    drawCablePreview();
                });
                $('cable-type').addEventListener('change', function () {
                    if (this.value === '') {
                        cableMode = false;
                        setHint('Pilih jenis kabel terlebih dahulu pada panel di samping.');
                        return;
                    }
                    activateCableMode();
                });
                $('cable-from-node').addEventListener('change', function () {
                    cableFromNodeId = this.value ? Number(this.value) : null;
                    const node = cableFromNodeId ? nodesById.get(cableFromNodeId) : null;
                    fillPortSelect($('cable-from-port'), node, null);
                    fillCableNodeSelect($('cable-to-node'), cableFromNodeId);
                    drawCablePreview();
                });
                $('cable-to-node').addEventListener('change', function () {
                    cableToNodeId = this.value ? Number(this.value) : null;
                    const node = cableToNodeId ? nodesById.get(cableToNodeId) : null;
                    fillPortSelect($('cable-to-port'), node, null);
                    drawCablePreview();
                });

                const createType = $('create-type');
                const refreshCreateForm = function () {
                    fillParentSelect($('create-parent'), createType.value, null, null);
                    $('create-ont-wrap').hidden = createType.value !== 'ont';
                };
                createType.addEventListener('change', refreshCreateForm);
                refreshCreateForm();
            }

            if (focusId && nodesById.has(focusId)) { selectNode(focusId); }
        });
    </script>
</x-app-layout>
