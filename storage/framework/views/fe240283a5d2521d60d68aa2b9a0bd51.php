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
    <div class="module-page pppoe-management-page">
        <div class="module-page-heading"><h1>Manajemen Akun PPPoE</h1><div class="module-heading-actions"><?php if(in_array(Auth::user()->role, ['owner', 'teknisi'], true)): ?><form method="POST" action="<?php echo e(route('pppoe-accounts.sync')); ?>"><?php echo csrf_field(); ?><button type="submit" class="reference-secondary-action">⟳ Sinkronkan MikroTik</button></form><?php endif; ?><a href="<?php echo e(route('customers.create')); ?>" class="reference-primary-action"><span>+</span> Tambah Akun PPPoE</a></div></div>
        <?php if(session('success')): ?><div class="flash flash-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(session('error')): ?><div class="flash flash-error"><?php echo e(session('error')); ?></div><?php endif; ?>
        <div class="module-table-card pppoe-table-card">
            <form method="GET" action="<?php echo e(route('pppoe-accounts.index')); ?>" class="pppoe-filter-row">
                <label><span>Perangkat MikroTik</span><select name="device_id"><option value="">Semua Perangkat</option><?php $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($device->id); ?>" <?php if((string) $deviceId === (string) $device->id): echo 'selected'; endif; ?>><?php echo e($device->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
                <label class="module-search-field"><img src="<?php echo e(asset('images/icons/search.svg')); ?>" alt=""><input type="search" name="q" value="<?php echo e($search); ?>" placeholder="Cari Username atau Pelanggan..."></label>
                <select name="presence"><option value="">Semua Status</option><option value="present" <?php if($presence === 'present'): echo 'selected'; endif; ?>>Provisioned</option><option value="missing" <?php if($presence === 'missing'): echo 'selected'; endif; ?>>Belum Ditemukan</option></select>
                <button type="submit" class="module-filter-button">☰ Filter</button>
            </form>
            <div class="module-table-scroll"><table class="module-reference-table pppoe-reference-table"><thead><tr><th>Username</th><th>Pelanggan</th><th>Profil Layanan</th><th>Perangkat MikroTik</th><th>Alamat IP</th><th>Sinkronisasi Terakhir</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
                <?php $__empty_1 = true; $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $accountStatus = !$account->is_present ? 'missing' : ($account->disabled ? 'disabled' : ($account->provision_status === 'failed' ? 'failed' : 'provisioned'));
                    ?>
                    <tr><td><?php echo e($account->username); ?></td><td><?php echo e($account->customer->name ?? '-'); ?></td><td><?php echo e($account->profile ?? $account->service ?? '-'); ?></td><td><?php echo e($account->mikrotikDevice->name ?? '-'); ?></td><td><?php echo e($account->remote_address ?? $account->local_address ?? '-'); ?></td><td><?php echo e(optional($account->last_synced_at)->format('d/m/Y H:i') ?? '-'); ?></td><td><span class="pppoe-status-badge <?php echo e($accountStatus); ?>"><i></i><?php echo e(match($accountStatus) {'provisioned' => 'Provisioned', 'disabled' => 'Disabled', 'failed' => 'Failed', default => 'Missing'}); ?></span></td><td><div class="pppoe-actions">
                        <a href="<?php echo e(route('pppoe-accounts.edit', $account)); ?>" class="pppoe-icon-action edit" title="Edit"><img src="<?php echo e(asset('images/icons/edit.svg')); ?>" alt=""></a>
                        <?php if(!$account->is_present || in_array($account->provision_status, ['pending', 'failed'], true)): ?><form action="<?php echo e(route('pppoe-accounts.provision', $account)); ?>" method="POST"><?php echo csrf_field(); ?><button class="pppoe-icon-action sync" title="Provision ulang">⟳</button></form><?php elseif($account->disabled): ?><form action="<?php echo e(route('pppoe-accounts.enable', $account)); ?>" method="POST"><?php echo csrf_field(); ?><button class="pppoe-icon-action enable" title="Aktifkan">▶</button></form><?php else: ?><form action="<?php echo e(route('pppoe-accounts.disable', $account)); ?>" method="POST"><?php echo csrf_field(); ?><button class="pppoe-icon-action disable" title="Nonaktifkan">−</button></form><?php endif; ?>
                    </div></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="empty-table">Belum ada data akun PPPoE.</td></tr>
                <?php endif; ?>
            </tbody></table></div>
            <div class="module-table-footer"><span>Menampilkan <?php echo e($accounts->firstItem() ?? 0); ?>-<?php echo e($accounts->lastItem() ?? 0); ?> dari <?php echo e($accounts->total()); ?> akun</span><?php echo e($accounts->links()); ?></div>
        </div>
    </div>
    <script>window.setTimeout(function () { window.location.reload(); }, 60000);</script>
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
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/pppoe-accounts/index.blade.php ENDPATH**/ ?>