<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php
        $mappedTotal = (int) $mappedCount;
        $unmappedTotal = (int) $unmappedCount;
        $allCustomersTotal = max($mappedTotal + $unmappedTotal, 1);
        $mappedPercentage = round(($mappedTotal / $allCustomersTotal) * 100);
        $unmappedPercentage = 100 - $mappedPercentage;
        $selectedMapCenter = $areaCenters[$area] ?? [-6.950, 109.935];
    ?>

    <div class="space-y-4">
        <div class="mb-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Map Pelanggan</h2>
            </div>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <form method="GET" action="<?php echo e(route('map.index')); ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <label class="flex min-w-0 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]">
                    <img src="<?php echo e(asset('images/icons/search.svg')); ?>" class="h-4 w-4 shrink-0 opacity-60" alt="">
                    <input type="search" name="q" value="<?php echo e($search); ?>" placeholder="Cari Pelanggan..." aria-label="Cari pelanggan" class="h-11 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
                </label>
                <select aria-label="Tipe pelanggan" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option>Tipe Pelanggan</option>
                    <option>Semua Pelanggan</option>
                </select>
                <select aria-label="Status tagihan" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option>Status Tagihan</option>
                    <option>Aktif</option>
                    <option>Menunggak</option>
                    <option>Terisolir</option>
                </select>
                <select name="area" aria-label="Alamat" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                    <option value="">Semua Alamat</option>
                    <?php $__currentLoopData = $areaOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $areaOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($areaOption); ?>" <?php if($area === $areaOption): echo 'selected'; endif; ?>><?php echo e($areaOption); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                    <img src="<?php echo e(asset('images/icons/filter.svg')); ?>" class="h-4 w-4 opacity-80" alt="">
                    Filter
                </button>
            </form>
        </section>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_320px]">
            <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 px-4 py-3">
                    <form method="GET" action="<?php echo e(route('map.index')); ?>" class="min-w-0">
                        <input type="hidden" name="q" value="<?php echo e($search); ?>">
                        <select name="area" aria-label="Pilih alamat map" onchange="this.form.submit()" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700">
                            <option value="">Semua Alamat</option>
                            <?php $__currentLoopData = $areaOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $areaOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($areaOption); ?>" <?php if($area === $areaOption): echo 'selected'; endif; ?>><?php echo e($areaOption); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </form>
                </div>

                <div id="customer-map" class="h-[520px] w-full bg-slate-100" aria-label="Peta lokasi pelanggan ASNet"></div>
                <?php if($mappedTotal === 0): ?>
                    <p class="border-t border-slate-200 px-4 py-3 text-xs text-slate-500">Belum ada marker pelanggan pada wilayah ini. Peta tetap dapat digeser dan dizoom.</p>
                <?php endif; ?>

                <div class="flex flex-wrap items-center gap-4 border-t border-slate-200 px-4 py-3 text-[11px] text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm bg-emerald-600"></i>Aktif</span>
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm bg-amber-600"></i>Tertunda</span>
                    <span class="inline-flex items-center gap-1.5"><i class="h-2.5 w-2.5 shrink-0 rounded-sm bg-slate-600"></i>Non-Aktif</span>
                </div>
            </section>

            <aside class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-900">Statistik Peta</h2>
                <div class="mt-4">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan Dipetakan</p>
                        <p class="font-mono text-sm font-bold tabular-nums text-slate-900"><?php echo e($mappedPercentage); ?>%</p>
                    </div>
                    <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-slate-900"><?php echo e(number_format($mappedTotal)); ?></p>
                    <div class="mt-2 h-1.5 w-full bg-slate-100"><span class="block h-full bg-[#026FAF]" style="width: <?php echo e($mappedPercentage); ?>%"></span></div>
                </div>
                <div class="mt-5">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan Belum Dipetakan</p>
                        <p class="font-mono text-sm font-bold tabular-nums text-amber-600"><?php echo e($unmappedPercentage); ?>%</p>
                    </div>
                    <p class="mt-1 font-mono text-2xl font-bold tabular-nums text-slate-900"><?php echo e(number_format($unmappedTotal)); ?></p>
                    <div class="mt-2 h-1.5 w-full bg-slate-100"><span class="block h-full bg-amber-600" style="width: <?php echo e($unmappedPercentage); ?>%"></span></div>
                </div>
                <div class="mt-5 space-y-2 border-t border-slate-200 pt-4">
                    <div class="flex items-center justify-between gap-3 text-xs"><span class="inline-flex items-center gap-2 text-slate-600"><i class="h-2.5 w-2.5 rounded-sm bg-emerald-600"></i>Aktif</span><b class="font-mono font-semibold tabular-nums text-slate-900"><?php echo e(number_format((int) ($statusCounts->get('active', 0)))); ?></b></div>
                    <div class="flex items-center justify-between gap-3 text-xs"><span class="inline-flex items-center gap-2 text-slate-600"><i class="h-2.5 w-2.5 rounded-sm bg-amber-600"></i>Tertunda</span><b class="font-mono font-semibold tabular-nums text-slate-900"><?php echo e(number_format((int) ($statusCounts->get('overdue', 0)))); ?></b></div>
                    <div class="flex items-center justify-between gap-3 text-xs"><span class="inline-flex items-center gap-2 text-slate-600"><i class="h-2.5 w-2.5 rounded-sm bg-slate-600"></i>Non-Aktif</span><b class="font-mono font-semibold tabular-nums text-slate-900"><?php echo e(number_format((int) ($statusCounts->get('inactive', 0)))); ?></b></div>
                </div>
                <a href="<?php echo e(route('customers.index', ['status' => 'unmapped'])); ?>" class="mt-5 inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                    Sinkronisasi Data
                </a>
            </aside>
        </div>

        <p class="pt-2 text-[11px] text-slate-400">© 2024 ASNet Billing Management. Semua hak dilindungi. Versi 2.1.0</p>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
        <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="">
        <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" crossorigin="">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin=""></script>
    <script>
            document.addEventListener('DOMContentLoaded', function () {
                const customers = <?php echo json_encode($customers, 15, 512) ?>;
                const mapElement = document.getElementById('customer-map');
                if (!mapElement || !window.L || !window.L.markerClusterGroup) return;

                // Jangan biarkan scroll halaman berubah menjadi zoom peta.
                // Zoom tetap tersedia melalui tombol +/- dan gesture pinch.
                const map = L.map(mapElement, {
                    scrollWheelZoom: false,
                    zoomControl: true,
                    doubleClickZoom: true,
                    dragging: true,
                }).setView(<?php echo json_encode($selectedMapCenter, 15, 512) ?>, 14);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                const markers = L.markerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 42 });
                const escapeHtml = (value) => String(value ?? '')
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
                const statusClass = { active: 'active', overdue: 'overdue', isolated: 'inactive', inactive: 'inactive' };

                customers.forEach((customer) => {
                    const markerIcon = L.divIcon({
                        className: 'asnet-map-marker-wrap',
                        html: `<span class="asnet-map-marker ${statusClass[customer.status] || 'active'}"></span>`,
                        iconSize: [26, 26],
                        iconAnchor: [13, 13],
                    });
                    const marker = L.marker([customer.latitude, customer.longitude], { icon: markerIcon });
                    marker.bindPopup(`
                        <div class="customer-map-popup reference-popup">
                            <strong>Detail Pelanggan</strong>
                            <div><span>Nama</span><b>${escapeHtml(customer.name)}</b></div>
                            <div><span>ID Pelanggan</span><b>${escapeHtml(customer.code)}</b></div>
                            <div><span>Paket</span><b>${escapeHtml(customer.package || '-')}</b></div>
                            <div><span>Status</span><b class="popup-status ${statusClass[customer.status] || 'active'}">● ${escapeHtml(customer.status)}</b></div>
                            <div><span>Alamat</span><b>${escapeHtml(customer.address)}</b></div>
                            <a href="${escapeHtml(customer.url)}">Buka detail</a>
                        </div>
                    `);
                    markers.addLayer(marker);
                });

                map.addLayer(markers);
                if (markers.getBounds().isValid()) map.fitBounds(markers.getBounds().pad(0.18));
            });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/map/index.blade.php ENDPATH**/ ?>