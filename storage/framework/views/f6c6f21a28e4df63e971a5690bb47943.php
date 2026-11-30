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
        /*
         * Defensive defaults keep the dashboard renderable while an old
         * cached route/controller is being replaced during local deployment.
         * The DashboardController still supplies the real values in normal use.
         */
        $stats = $stats ?? [];
        $stats += [
            'activeCustomers' => 0,
            'totalCustomers' => $stats['activeCustomers'] ?? 0,
            'unpaidInvoices' => 0,
            'overdueInvoices' => 0,
            'isolatedCustomers' => 0,
            'pendingPaymentAmount' => 0,
        ];
        $revenueByMonth = collect($revenueByMonth ?? []);
        if ($revenueByMonth->isEmpty()) {
            $revenueByMonth = collect(range(6, 0))->map(fn (int $monthsAgo): array => [
                'label' => now()->subMonths($monthsAgo)->translatedFormat('M'),
                'amount' => 0,
            ]);
        }
        $maxRevenue = $maxRevenue ?? max((float) $revenueByMonth->max('amount'), 1);
        $recentPayments = $recentPayments ?? collect();
        $priorityCustomers = $priorityCustomers ?? collect();
        $chartWidth = 1000;
        $chartHeight = 210;
        $chartPoints = $revenueByMonth->values()->map(function ($month, $index) use ($chartWidth, $chartHeight, $maxRevenue, $revenueByMonth) {
            $x = $revenueByMonth->count() > 1 ? ($index / ($revenueByMonth->count() - 1)) * $chartWidth : $chartWidth / 2;
            $y = $chartHeight - (($month['amount'] / max($maxRevenue, 1)) * 165) - 15;
            return number_format($x, 1, '.', '') . ',' . number_format($y, 1, '.', '');
        })->implode(' ');
        $areaPoints = '0,' . $chartHeight . ' ' . $chartPoints . ' ' . $chartWidth . ',' . $chartHeight;
        $currentRevenue = (float) $revenueByMonth->last()['amount'];
    ?>

    <div class="dashboard-hero">
        <div>
            <h1>Ringkasan Billing WiFi</h1>
            <p>Pendapatan, status pelanggan, dan tagihan yang perlu ditindaklanjuti.</p>
        </div>
        <div class="dashboard-actions">
            <a href="<?php echo e(route('customers.create')); ?>" class="dashboard-action primary"><img src="<?php echo e(asset('images/icons/plus.svg')); ?>" alt=""> Pelanggan baru</a>
            <a href="<?php echo e(route('invoices.create')); ?>" class="dashboard-action"><img src="<?php echo e(asset('images/icons/plus.svg')); ?>" alt=""> Buat invoice</a>
        </div>
    </div>

    <section class="billing-summary" aria-label="Ringkasan billing WiFi">
        <div class="billing-summary-revenue">
            <span class="billing-summary-label">Pendapatan Bulan Ini</span>
            <strong class="billing-summary-amount">Rp <?php echo e(number_format($currentRevenue, 0, ',', '.')); ?></strong>
            <span class="billing-summary-note">Pembayaran terverifikasi</span>
        </div>
        <div class="billing-summary-customers">
            <span class="billing-summary-label">Status Pelanggan</span>
            <div class="billing-count"><span>Aktif</span><strong><?php echo e(number_format($stats['activeCustomers'])); ?></strong></div>
            <div class="billing-count is-isolated"><span>Terisolir</span><strong><?php echo e(number_format($stats['isolatedCustomers'])); ?></strong></div>
            <div class="billing-count"><span>Total</span><strong><?php echo e(number_format($stats['totalCustomers'])); ?></strong></div>
        </div>
        <div class="billing-trend">
            <span class="billing-summary-label">Pendapatan 7 bulan terakhir</span>
            <svg viewBox="0 0 <?php echo e($chartWidth); ?> <?php echo e($chartHeight); ?>" preserveAspectRatio="none" role="img" aria-label="Grafik pendapatan terverifikasi tujuh bulan terakhir">
                <polyline points="<?php echo e($chartPoints); ?>" fill="none" style="stroke:var(--blue)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
            </svg>
            <div class="billing-trend-axis" aria-hidden="true"><?php $__currentLoopData = $revenueByMonth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($month['label']); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </div>
    </section>

    <section class="dashboard-panel billing-overdue-panel" aria-labelledby="billing-overdue-heading">
        <div class="panel-heading billing-overdue-heading">
            <div>
                <h2 id="billing-overdue-heading">Tagihan Jatuh Tempo</h2>
                <p><?php echo e(number_format($stats['overdueInvoices'])); ?> terlambat, <?php echo e(number_format($stats['unpaidInvoices'])); ?> belum bayar. Total Rp <?php echo e(number_format((float) $stats['pendingPaymentAmount'], 0, ',', '.')); ?>.</p>
            </div>
            <a href="<?php echo e(route('customers.index')); ?>">Lihat pelanggan</a>
        </div>

        <div class="billing-overdue-table-wrap table-scroll">
            <table class="billing-overdue-table">
                <thead><tr><th>Pelanggan</th><th>No. Invoice</th><th>Jatuh Tempo</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $priorityCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $__currentLoopData = $customer->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><strong><?php echo e($customer->name); ?></strong><small><?php echo e($customer->internetPackage->name ?? 'Paket belum ditentukan'); ?></small></td>
                                <td class="billing-due"><?php echo e($invoice->invoice_number); ?></td>
                                <td class="billing-due"><?php echo e(optional($invoice->due_date)->translatedFormat('d M Y')); ?></td>
                                <td class="billing-amount">Rp <?php echo e(number_format((float) $invoice->total_amount, 0, ',', '.')); ?></td>
                                <td><span class="status-badge status-<?php echo e($invoice->status); ?>"><?php echo e($invoice->status === 'overdue' ? 'Terlambat' : 'Belum Bayar'); ?></span></td>
                                <td><a href="<?php echo e(route('customers.show', $customer)); ?>">Lihat pelanggan</a></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($customer->invoices->isEmpty()): ?>
                            <tr><td colspan="6" class="empty-table">Tidak ada tagihan untuk <?php echo e($customer->name); ?>.</td></tr>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="empty-table">Tidak ada tagihan jatuh tempo saat ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="billing-mobile-list">
            <?php $__empty_1 = true; $__currentLoopData = $priorityCustomers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $__currentLoopData = $customer->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="billing-mobile-card">
                        <div class="billing-mobile-card-head">
                            <strong><?php echo e($customer->name); ?></strong>
                            <span class="status-badge status-<?php echo e($invoice->status); ?>"><?php echo e($invoice->status === 'overdue' ? 'Terlambat' : 'Belum Bayar'); ?></span>
                        </div>
                        <strong class="billing-amount">Rp <?php echo e(number_format((float) $invoice->total_amount, 0, ',', '.')); ?></strong>
                        <dl>
                            <dt>Invoice</dt><dd class="billing-due"><?php echo e($invoice->invoice_number); ?></dd>
                            <dt>Jatuh tempo</dt><dd class="billing-due"><?php echo e(optional($invoice->due_date)->translatedFormat('d M Y')); ?></dd>
                            <dt>Paket</dt><dd><?php echo e($customer->internetPackage->name ?? 'Belum ditentukan'); ?></dd>
                        </dl>
                        <a href="<?php echo e(route('customers.show', $customer)); ?>">Lihat pelanggan</a>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($customer->invoices->isEmpty()): ?>
                    <p class="empty-inline">Tidak ada tagihan untuk <?php echo e($customer->name); ?>.</p>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="empty-inline">Tidak ada tagihan jatuh tempo saat ini.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="billing-recent" aria-labelledby="billing-recent-heading">
        <h2 id="billing-recent-heading">Pembayaran terverifikasi terbaru</h2>
        <ul>
            <?php $__empty_1 = true; $__currentLoopData = $recentPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li>
                    <span><?php echo e($payment->invoice->customer->name ?? '-'); ?></span>
                    <span class="billing-amount">Rp <?php echo e(number_format((float) $payment->amount, 0, ',', '.')); ?></span>
                    <time datetime="<?php echo e(optional($payment->verified_at)->toIso8601String()); ?>"><?php echo e(optional($payment->verified_at)->diffForHumans()); ?></time>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li>Belum ada pembayaran terverifikasi.</li>
            <?php endif; ?>
        </ul>
    </section>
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
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/dashboard.blade.php ENDPATH**/ ?>