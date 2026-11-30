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
            <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-sky-500">Operasional WiFi</p>
            <h2 class="mt-2 text-xl font-semibold tracking-tight text-slate-900">Daftar Pelanggan</h2>
            <p class="mt-1 text-[13px] text-slate-500">Kelola data pelanggan, paket, dan status layanan.</p>
        </div>
        <a href="<?php echo e(route('customers.create')); ?>" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">+ Pelanggan Baru</a>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
        <div class="flex flex-wrap gap-2" aria-label="Filter status pelanggan">
            <a href="<?php echo e(route('customers.index', array_filter(['q' => $search, 'package_id' => $packageId], fn ($part) => $part !== null && $part !== ''))); ?>" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-[11px] font-semibold transition-colors duration-150 <?php echo e($status === '' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'); ?>">Semua</a>
            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('customers.index', array_filter(['q' => $search, 'package_id' => $packageId, 'status' => $value], fn ($part) => $part !== null && $part !== ''))); ?>" class="inline-flex min-h-[44px] items-center rounded-lg px-3 text-[11px] font-semibold transition-colors duration-150 <?php echo e($status === $value ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'); ?>"><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <form method="GET" action="<?php echo e(route('customers.index')); ?>" class="mt-4 flex flex-col gap-3 border-t border-slate-200 pt-4 lg:flex-row lg:items-center">
            <label class="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 transition-colors duration-150 focus-within:border-[#026FAF]">
                <img src="<?php echo e(asset('images/icons/search.svg')); ?>" class="h-4 w-4 shrink-0 opacity-60" alt="">
                <input type="search" name="q" value="<?php echo e($search); ?>" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" class="h-11 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
            </label>
            <select name="package_id" aria-label="Filter paket" class="h-11 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-xs text-slate-700 lg:w-52">
                <option value="">Semua Paket</option>
                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($package->id); ?>" <?php if((string) $packageId === (string) $package->id): echo 'selected'; endif; ?>><?php echo e($package->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button type="submit" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#026FAF] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Terapkan Filter</button>
        </form>
    </section>

    <section class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left">
                <thead class="bg-slate-100/80">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pelanggan</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">WhatsApp</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh Tempo</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $statusTone = match ($customer->status) {
                                'active' => 'bg-emerald-600',
                                'isolated' => 'bg-red-600',
                                'overdue' => 'bg-amber-600',
                                default => 'bg-slate-600',
                            };
                        ?>
                        <tr class="transition-colors duration-150 hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600"><?php echo e($customer->customer_code); ?></td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-slate-100 text-[11px] font-semibold text-slate-700"><?php echo e(strtoupper(substr($customer->name, 0, 1))); ?></span>
                                    <div class="min-w-0">
                                        <a href="<?php echo e(route('customers.show', $customer)); ?>" class="block min-h-[44px] truncate text-xs font-semibold leading-[44px] text-slate-900 hover:text-[#026FAF]"><?php echo e($customer->name); ?></a>
                                        <p class="mt-0.5 truncate text-[11px] text-slate-400"><?php echo e($customer->internetPackage->name ?? 'Paket belum ditentukan'); ?> <span class="font-mono tabular-nums">IP <?php echo e($customer->pppoeAccount->remote_address ?? '-'); ?></span></p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600"><?php echo e($customer->whatsapp_number ?? '-'); ?></td>
                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600"><?php echo e($customer->due_day); ?> <?php echo e(now()->translatedFormat('M Y')); ?></td>
                            <td class="whitespace-nowrap px-4 py-2.5"><span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-semibold text-white <?php echo e($statusTone); ?>"><?php echo e($statuses[$customer->status] ?? $customer->status); ?></span></td>
                            <td class="whitespace-nowrap px-4 py-2.5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="<?php echo e(route('customers.show', $customer)); ?>" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-200 px-2 text-[11px] font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50">Detail</a>
                                    <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="inline-flex min-h-[44px] items-center rounded-lg px-2 text-[11px] font-medium text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900">Ubah</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data pelanggan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="flex flex-col gap-3 border-t border-slate-200 px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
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