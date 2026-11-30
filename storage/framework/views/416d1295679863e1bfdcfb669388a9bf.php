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
    <div class="customer-list-page">
        <div class="reference-page-heading">
            <div>
                <h1>Daftar Pelanggan</h1>
            </div>
        </div>

        <div class="reference-content-card customer-list-card">
            <form method="GET" action="<?php echo e(route('customers.index')); ?>" class="customer-list-filters">
                <label class="customer-search-field">
                    <img src="<?php echo e(asset('images/icons/search.svg')); ?>" alt="">
                    <input type="search" name="q" value="<?php echo e($search); ?>" placeholder="Cari pelanggan..." aria-label="Cari pelanggan">
                </label>
                <select name="status" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if($status === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="package_id" aria-label="Filter paket">
                    <option value="">Semua Paket</option>
                    <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($package->id); ?>" <?php if((string) $packageId === (string) $package->id): echo 'selected'; endif; ?>><?php echo e($package->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="customer-filter-button">Filter</button>
                <a href="<?php echo e(route('customers.create')); ?>" class="reference-primary-action"><span aria-hidden="true">+</span> Pelanggan Baru</a>
            </form>

            <div class="reference-table-panel customer-table-panel">
                <div class="overflow-x-auto">
                    <table class="customer-reference-table">
                        <thead>
                            <tr>
                                <th>Kode Pelanggan</th>
                                <th>Nama</th>
                                <th>Paket</th>
                                <th>WhatsApp</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($customer->customer_code); ?></td>
                                    <td class="customer-name-cell"><?php echo e($customer->name); ?></td>
                                    <td><?php echo e($customer->internetPackage->name ?? '-'); ?></td>
                                    <td><?php echo e($customer->whatsapp_number ?? '-'); ?></td>
                                    <td><?php echo e($customer->due_day); ?> <?php echo e(now()->translatedFormat('M Y')); ?></td>
                                    <td><span class="status-badge status-<?php echo e($customer->status); ?>"><?php echo e($statuses[$customer->status] ?? $customer->status); ?></span></td>
                                    <td>
                                        <div class="customer-table-actions">
                                            <a href="<?php echo e(route('customers.show', $customer)); ?>" class="table-view-button"><img src="<?php echo e(asset('images/icons/eye.svg')); ?>" alt=""> Detail</a>
                                            <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="table-edit-button"><img src="<?php echo e(asset('images/icons/edit.svg')); ?>" alt=""> Ubah</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="7" class="empty-table">Belum ada data pelanggan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="customer-table-footer">
                    <span>Menampilkan <?php echo e($customers->firstItem() ?? 0); ?>-<?php echo e($customers->lastItem() ?? 0); ?> dari <?php echo e($customers->total()); ?> data</span>
                    <div><?php echo e($customers->onEachSide(1)->links()); ?></div>
                </div>
            </div>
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
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/customers/index.blade.php ENDPATH**/ ?>