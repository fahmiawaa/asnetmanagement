<?php
    $customerGroupOpen = request()->routeIs('customers.*') || request()->routeIs('map.*');
    $billingGroupOpen = request()->routeIs('invoices.*') || request()->routeIs('payments.*');
    $networkGroupOpen = request()->routeIs('pppoe-accounts.*') || request()->routeIs('ont-devices.*') || request()->routeIs('network.*') || request()->routeIs('mikrotik-devices.*') || request()->routeIs('isolation-logs.*') || request()->routeIs('optical-alerts.*') || request()->routeIs('device-tasks.*');
    $reportGroupOpen = request()->routeIs('reports.*') || request()->routeIs('audit-logs.*') || request()->routeIs('operations.*');
    $settingsGroupOpen = request()->routeIs('internet-packages.*') || request()->routeIs('users.*') || request()->routeIs('genieacs.*');
?>

<aside
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-800/80 bg-[#090D16] text-slate-300 transition-transform duration-150 ease-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    aria-label="Navigasi utama"
>
    <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-slate-800/80 px-4">
        <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-[44px] min-w-0 items-center gap-3" aria-label="ASNet Management">
            <img src="<?php echo e(asset('images/icons/asnet-sidebar-mark.svg')); ?>" class="h-8 w-8 shrink-0 brightness-0 invert" alt="ASNet">
            <span class="min-w-0 leading-tight">
                <strong class="block truncate text-sm font-semibold tracking-tight text-white">ASNet Management</strong>
                <small class="mt-0.5 block text-[10px] font-medium uppercase tracking-wider text-slate-500">Billing Console</small>
            </span>
        </a>
        <button type="button" class="grid min-h-[44px] min-w-[44px] shrink-0 place-items-center rounded-lg border border-slate-800 bg-slate-900 text-slate-300 transition-colors duration-150 hover:bg-slate-800 lg:hidden" @click="sidebarOpen = false" aria-label="Tutup navigasi">
            <img src="<?php echo e(asset('images/icons/close.svg')); ?>" class="h-5 w-5 brightness-0 invert" alt="">
        </button>
    </div>

    <div class="min-h-0 flex-1 overflow-y-auto px-3 py-5">
        <?php if(Auth::user()->role === 'pelanggan'): ?>
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Portal Saya</p>
            <nav class="space-y-1" aria-label="Navigasi pelanggan">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('dashboard') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>">
                    <img src="<?php echo e(asset('images/icons/dashboard.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Dashboard Saya</span>
                </a>
                <a href="<?php echo e(route('customer.invoices.index')); ?>" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('customer.invoices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>">
                    <img src="<?php echo e(asset('images/icons/invoice.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Invoice Saya</span>
                </a>
                <a href="<?php echo e(route('customer.payments.index')); ?>" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('customer.payments.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>">
                    <img src="<?php echo e(asset('images/icons/payment.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Pembayaran Saya</span>
                </a>
            </nav>
        <?php else: ?>
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ringkasan</p>
            <nav class="space-y-1" aria-label="Navigasi utama">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('dashboard') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>">
                    <img src="<?php echo e(asset('images/icons/dashboard.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Dashboard</span>
                </a>
            </nav>

            <p class="px-3 pb-2 pt-7 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Operasional WiFi</p>
            <nav class="space-y-1" aria-label="Navigasi operasional">
                <div x-data="{ open: <?php echo \Illuminate\Support\Js::from($customerGroupOpen)->toHtml() ?> }">
                    <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e($customerGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>" @click="open = !open" :aria-expanded="open.toString()">
                        <img src="<?php echo e(asset('images/icons/customers.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                        <span class="flex-1">Pelanggan</span>
                        <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </button>
                    <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                        <a href="<?php echo e(route('customers.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('customers.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Daftar Pelanggan</a>
                        <a href="<?php echo e(route('map.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('map.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Map Pelanggan</a>
                    </div>
                </div>

                <?php if(in_array(Auth::user()->role, ['owner', 'admin', 'teknisi'], true)): ?>
                    <div x-data="{ open: <?php echo \Illuminate\Support\Js::from($networkGroupOpen)->toHtml() ?> }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e($networkGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="<?php echo e(asset('images/icons/pppoe.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Network</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="<?php echo e(route('pppoe-accounts.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('pppoe-accounts.index', 'pppoe-accounts.edit') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Akun PPPoE</a>
                            <a href="<?php echo e(route('pppoe-accounts.sessions')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('pppoe-accounts.sessions') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Sesi PPPoE Aktif</a>
                            <a href="<?php echo e(route('ont-devices.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('ont-devices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">ONT Devices</a>
                            <a href="<?php echo e(route('optical-alerts.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('optical-alerts.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Gangguan</a>
                            <a href="<?php echo e(route('device-tasks.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('device-tasks.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Task Perangkat</a>
                            <a href="<?php echo e(route('network.topology')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('network.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Topologi PON</a>
                            <?php if(in_array(Auth::user()->role, ['owner', 'teknisi'], true)): ?>
                                <a href="<?php echo e(route('mikrotik-devices.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('mikrotik-devices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Perangkat MikroTik</a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('isolation-logs.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('isolation-logs.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Log Isolasi</a>
                        </div>
                    </div>
                <?php endif; ?>
            </nav>

            <?php if(in_array(Auth::user()->role, ['owner', 'admin'], true)): ?>
                <p class="px-3 pb-2 pt-7 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Keuangan</p>
                <nav class="space-y-1" aria-label="Navigasi keuangan">
                    <div x-data="{ open: <?php echo \Illuminate\Support\Js::from($billingGroupOpen)->toHtml() ?> }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e($billingGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="<?php echo e(asset('images/icons/invoice.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Billing</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="<?php echo e(route('invoices.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('invoices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Invoice</a>
                            <a href="<?php echo e(route('payments.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('payments.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Pembayaran</a>
                        </div>
                    </div>

                    <div x-data="{ open: <?php echo \Illuminate\Support\Js::from($reportGroupOpen)->toHtml() ?> }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e($reportGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="<?php echo e(asset('images/icons/report.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Laporan</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="<?php echo e(route('reports.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('reports.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Laporan Billing</a>
                            <a href="<?php echo e(route('operations.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('operations.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Monitoring Operasional</a>
                            <a href="<?php echo e(route('audit-logs.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('audit-logs.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Audit Log</a>
                        </div>
                    </div>
                </nav>
            <?php endif; ?>

            <?php if(Auth::user()->role === 'owner' || Auth::user()->role === 'admin'): ?>
                <p class="px-3 pb-2 pt-7 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Infrastruktur</p>
                <nav class="space-y-1" aria-label="Navigasi pengaturan">
                    <div x-data="{ open: <?php echo \Illuminate\Support\Js::from($settingsGroupOpen)->toHtml() ?> }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 <?php echo e($settingsGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white'); ?>" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="<?php echo e(asset('images/icons/settings.svg')); ?>" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Pengaturan</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="<?php echo e(route('internet-packages.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('internet-packages.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Paket Internet</a>
                            <a href="<?php echo e(route('genieacs.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('genieacs.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">GenieACS</a>
                            <?php if(Auth::user()->role === 'owner'): ?>
                                <a href="<?php echo e(route('users.index')); ?>" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 <?php echo e(request()->routeIs('users.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white'); ?>">Manajemen User</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="shrink-0 border-t border-slate-800/80 p-3">
        <div class="rounded-xl border border-slate-800 bg-white/5 p-3">
            <div class="flex items-center gap-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sky-500/15 text-xs font-semibold text-sky-400"><?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?></span>
                <span class="min-w-0 flex-1 leading-tight">
                    <strong class="block truncate text-xs font-semibold text-slate-100"><?php echo e(Auth::user()->name ?? 'Admin'); ?></strong>
                    <small class="mt-1 block truncate text-[11px] text-slate-400"><?php echo e(Auth::user()->role === 'pelanggan' ? 'Pelanggan' : ucfirst(Auth::user()->role ?? 'Administrator')); ?></small>
                </span>
            </div>
            <div class="mt-2 flex items-center gap-2 border-t border-slate-800 pt-2">
                <a href="<?php echo e(route('profile.edit')); ?>" class="flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-lg px-2 text-[11px] font-medium text-slate-300 transition-colors duration-150 hover:bg-white/5 hover:text-white">
                    <img src="<?php echo e(asset('images/icons/settings.svg')); ?>" class="h-4 w-4 brightness-0 invert opacity-70" alt=""> Profil
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex min-h-[44px] items-center justify-center gap-2 rounded-lg px-3 text-[11px] font-medium text-slate-300 transition-colors duration-150 hover:bg-red-500/10 hover:text-red-400">
                        <img src="<?php echo e(asset('images/icons/logout.svg?v=2')); ?>" class="h-4 w-4 brightness-0 invert opacity-70" alt=""> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>