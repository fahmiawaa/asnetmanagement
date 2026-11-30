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
    <div class="module-page invoice-module-page">
        <div class="module-page-heading"><h1>Manajemen Invoice</h1><a href="<?php echo e(route('invoices.create')); ?>" class="reference-primary-action"><span>+</span> Buat Invoice</a></div>
        <div class="module-stat-grid">
            <div class="module-stat-card"><span class="module-stat-icon blue"><img src="<?php echo e(asset('images/icons/invoice.svg')); ?>" alt=""></span><div><small>Total Tagihan</small><strong>Rp <?php echo e(number_format((float) $invoiceStats['total'], 0, ',', '.')); ?></strong></div></div>
            <div class="module-stat-card"><span class="module-stat-icon green"><img src="<?php echo e(asset('images/icons/check.svg')); ?>" alt=""></span><div><small>Lunas</small><strong>Rp <?php echo e(number_format((float) $invoiceStats['paid'], 0, ',', '.')); ?></strong></div></div>
            <div class="module-stat-card"><span class="module-stat-icon orange"><img src="<?php echo e(asset('images/icons/alert.svg')); ?>" alt=""></span><div><small>Belum Bayar</small><strong>Rp <?php echo e(number_format((float) $invoiceStats['unpaid'], 0, ',', '.')); ?></strong></div></div>
            <div class="module-stat-card"><span class="module-stat-icon red"><img src="<?php echo e(asset('images/icons/alert.svg')); ?>" alt=""></span><div><small>Terlambat</small><strong>Rp <?php echo e(number_format((float) $invoiceStats['overdue'], 0, ',', '.')); ?></strong></div></div>
        </div>
        <div class="module-table-card">
            <form method="GET" action="<?php echo e(route('invoices.index')); ?>" class="module-filter-row">
                <label class="module-search-field"><img src="<?php echo e(asset('images/icons/search.svg')); ?>" alt=""><input type="search" name="q" value="<?php echo e($search); ?>" placeholder="Cari nomor invoice, pelanggan..."></label>
                <label class="module-date-field"><img src="<?php echo e(asset('images/icons/calendar.svg')); ?>" alt=""><input type="date" name="due_from" value="<?php echo e($dueFrom); ?>"><span>–</span><input type="date" name="due_to" value="<?php echo e($dueTo); ?>"></label>
                <select name="status"><option value="">Semua Status</option><option value="paid" <?php if($status === 'paid'): echo 'selected'; endif; ?>>Lunas</option><option value="unpaid" <?php if($status === 'unpaid'): echo 'selected'; endif; ?>>Belum Bayar</option><option value="overdue" <?php if($status === 'overdue'): echo 'selected'; endif; ?>>Terlambat</option><option value="cancelled" <?php if($status === 'cancelled'): echo 'selected'; endif; ?>>Dibatalkan</option></select>
                <button type="submit" class="module-filter-button">Filter</button>
            </form>
            <div class="module-table-scroll"><table class="module-reference-table"><thead><tr><th>Nomor Invoice</th><th>Pelanggan</th><th>Periode Tagihan</th><th>Jatuh Tempo</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
                <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($invoice->invoice_number); ?></td><td><?php echo e($invoice->customer->name ?? '-'); ?></td><td><?php echo e(optional($invoice->period_start)->format('M Y')); ?></td><td><?php echo e(optional($invoice->due_date)->format('d/m/Y')); ?></td><td>Rp <?php echo e(number_format((float) $invoice->total_amount, 0, ',', '.')); ?></td><td><span class="status-badge status-<?php echo e($invoice->status); ?>"><?php echo e(match($invoice->status) {'paid' => 'Lunas', 'unpaid' => 'Belum Bayar', 'overdue' => 'Terlambat', 'cancelled' => 'Dibatalkan', default => $invoice->status}); ?></span></td><td><a href="<?php echo e(route('invoices.show', $invoice)); ?>" class="row-more">•••</a></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="empty-table">Belum ada data invoice.</td></tr>
                <?php endif; ?>
            </tbody></table></div>
            <div class="module-table-footer"><span>Menampilkan <?php echo e($invoices->firstItem() ?? 0); ?>-<?php echo e($invoices->lastItem() ?? 0); ?> dari <?php echo e($invoices->total()); ?> data</span><?php echo e($invoices->links()); ?></div>
        </div>
    </div>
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
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/invoices/index.blade.php ENDPATH**/ ?>