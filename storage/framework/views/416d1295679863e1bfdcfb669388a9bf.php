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
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900">Daftar Pelanggan</h1>
            <p class="mt-1 text-[13px] text-slate-500">Kelola data pelanggan, paket, dan status layanan.</p>
        </div>
        <a href="<?php echo e(route('customers.create')); ?>" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]"><span aria-hidden="true">+</span> Pelanggan Baru</a>
    </div>

    <section class="asnet-card overflow-hidden">
        <form method="GET" action="<?php echo e(route('customers.index')); ?>" class="asnet-filter flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center">
            <label class="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]">
                <img src="<?php echo e(asset('images/icons/search.svg')); ?>" class="h-4 w-4 shrink-0 opacity-60" alt="">
                <input type="search" name="q" value="<?php echo e($search); ?>" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" class="h-10 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
            </label>
            <select name="status" aria-label="Filter status" class="h-10 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 sm:w-40">
                <option value="">Semua Status</option>
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if($status === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="package_id" aria-label="Filter paket" class="h-10 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 sm:w-44">
                <option value="">Semua Paket</option>
                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($package->id); ?>" <?php if((string) $packageId === (string) $package->id): echo 'selected'; endif; ?>><?php echo e($package->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="inline-flex h-10 shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="asnet-table min-w-[900px]">
                <thead class="bg-slate-100">
                    <tr>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode Pelanggan</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nama</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Paket</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">WhatsApp</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">IP Address</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                        <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $statusTone = match ($customer->status) {
                                'active' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'isolated' => 'border-red-200 bg-red-50 text-red-700',
                                'overdue' => 'border-amber-200 bg-amber-50 text-amber-700',
                                default => 'border-slate-200 bg-slate-100 text-slate-600',
                            };
                        ?>
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600"><?php echo e($customer->customer_code); ?></td>
                            <td class="px-4 py-2.5 font-medium text-slate-900"><?php echo e($customer->name); ?></td>
                            <td class="px-4 py-2.5 text-slate-600"><?php echo e($customer->internetPackage->name ?? '-'); ?></td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600"><?php echo e($customer->whatsapp_number ?? '-'); ?></td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600"><?php echo e($customer->pppoeAccount->remote_address ?? '-'); ?></td>
                            <td class="px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600"><?php echo e($customer->due_day); ?> <?php echo e(now()->translatedFormat('M Y')); ?></td>
                            <td class="px-4 py-2.5">
                                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-medium <?php echo e($statusTone); ?>"><?php echo e($statuses[$customer->status] ?? $customer->status); ?></span>
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="<?php echo e(route('customers.show', $customer)); ?>" class="inline-flex min-h-9 items-center gap-1 rounded-md px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-sky-50"><img src="<?php echo e(asset('images/icons/eye.svg')); ?>" class="h-3.5 w-3.5" alt=""> Detail</a>
                                    <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="inline-flex min-h-9 items-center gap-1 rounded-md px-2 text-[11px] font-medium text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900"><img src="<?php echo e(asset('images/icons/edit.svg')); ?>" class="h-3.5 w-3.5" alt=""> Ubah</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data pelanggan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="asnet-table-footer flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-mono text-[11px] tabular-nums text-slate-500">Menampilkan <?php echo e($customers->firstItem() ?? 0); ?>-<?php echo e($customers->lastItem() ?? 0); ?> dari <?php echo e($customers->total()); ?> data</p>
            <div class="min-w-0"><?php echo e($customers->onEachSide(1)->links()); ?></div>
        </div>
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
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/customers/index.blade.php ENDPATH**/ ?>