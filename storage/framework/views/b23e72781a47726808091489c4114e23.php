<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/icons/asnet-mark.svg')); ?>">
        <title><?php echo e(config('app.name', 'ASNet Billing')); ?></title>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body>
        <?php
            $unreadNotificationCount = Auth::user()->unreadNotifications()->count();
        ?>
        <div class="asnet-shell min-h-screen bg-slate-50 text-slate-900" x-data="{ sidebarOpen: false }">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="min-w-0 md:pl-60">
                <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white/80 px-4 backdrop-blur-md sm:px-6">
                    <div class="flex min-w-0 items-center gap-3">
                        <button type="button" class="grid h-11 w-11 shrink-0 place-items-center rounded-md border border-slate-200 bg-white text-slate-700 transition-colors duration-150 hover:bg-slate-100 md:hidden" @click="sidebarOpen = true" aria-label="Buka navigasi">
                            <img src="<?php echo e(asset('images/icons/menu.svg')); ?>" class="h-5 w-5" alt="">
                        </button>
                        <div class="asnet-topbar-heading min-w-0 truncate text-slate-900 [&_h1]:text-xl [&_h1]:font-semibold [&_h1]:tracking-tight [&_h2]:text-xl [&_h2]:font-semibold [&_h2]:tracking-tight">
                            <?php if(isset($header)): ?>
                                <?php echo e($header); ?>

                            <?php else: ?>
                                <h1 class="truncate text-xl font-semibold tracking-tight text-slate-900"><?php echo e(\Illuminate\Support\Str::headline(\Illuminate\Support\Str::afterLast(request()->route()?->getName() ?? 'dashboard', '.'))); ?></h1>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if(Auth::user()->role !== 'pelanggan'): ?>
                        <form class="hidden min-w-0 items-center gap-2 rounded-md border border-slate-200 bg-slate-50 px-3 transition-colors duration-150 focus-within:border-[#026FAF] md:flex lg:w-72" method="GET" action="<?php echo e(route('customers.index')); ?>">
                            <img src="<?php echo e(asset('images/icons/search.svg')); ?>" class="h-4 w-4 shrink-0 opacity-60" alt="">
                            <input type="search" name="q" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" class="h-10 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
                        </form>
                    <?php endif; ?>

                    <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                        <?php if(in_array(Auth::user()->role, ['owner', 'admin'], true)): ?>
                            <a href="<?php echo e(route('invoices.create')); ?>" class="hidden min-h-11 items-center rounded-md bg-[#026FAF] px-3 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91] lg:inline-flex">Buat invoice</a>
                        <?php endif; ?>

                        <div class="topbar-notification-wrap relative" data-notification-center>
                            <button type="button" class="topbar-notification grid h-11 w-11 place-items-center rounded-md border border-slate-200 bg-white text-slate-600 transition-colors duration-150 hover:bg-slate-100" data-notification-toggle aria-label="Buka notifikasi" aria-expanded="false">
                                <img src="<?php echo e(asset('images/icons/notification.svg')); ?>" class="h-5 w-5" alt="">
                                <span data-notification-badge <?php if($unreadNotificationCount === 0): ?> hidden <?php endif; ?>><?php echo e($unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount); ?></span>
                            </button>
                            <section class="notification-popover" data-notification-popover hidden aria-label="Notifikasi">
                                <div class="notification-popover-heading">
                                    <div>
                                        <strong>Notifikasi</strong>
                                        <small data-notification-summary>Memuat notifikasi...</small>
                                    </div>
                                    <button type="button" class="notification-mark-all" data-notification-mark-all> Tandai semua dibaca </button>
                                </div>
                                <div class="notification-list" data-notification-list>
                                    <p class="notification-empty">Memuat notifikasi...</p>
                                </div>
                                <button type="button" class="notification-browser-button" data-notification-browser>
                                    <img src="<?php echo e(asset('images/icons/notification.svg')); ?>" alt="">
                                    <span>Aktifkan notifikasi browser</span>
                                </button>
                            </section>
                        </div>

                        <a href="<?php echo e(route('profile.edit')); ?>" class="flex min-h-11 items-center gap-2 rounded-md px-1.5 transition-colors duration-150 hover:bg-slate-100 sm:px-2" aria-label="Buka profil dan pengaturan akun">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-700"><?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?></span>
                            <span class="hidden min-w-0 text-left leading-tight lg:block">
                                <strong class="block truncate text-xs font-semibold text-slate-900"><?php echo e(Auth::user()->name ?? 'Admin'); ?></strong>
                                <small class="mt-0.5 block truncate text-[10px] text-slate-400"><?php echo e(Auth::user()->role === 'pelanggan' ? 'Pelanggan' : ucfirst(Auth::user()->role ?? 'Administrator')); ?></small>
                            </span>
                            <img class="hidden h-4 w-4 opacity-60 lg:block" src="<?php echo e(asset('images/icons/chevron-down.svg')); ?>" alt="">
                        </a>
                    </div>
                </header>

                <main class="app-content asnet-content mx-auto w-full">
                    <?php if(session('success')): ?>
                        <div class="flash flash-success" role="status">
                            <span class="flash-icon"><img src="<?php echo e(asset('images/icons/check.svg')); ?>" alt=""></span>
                            <span><?php echo e(session('success')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="flash flash-error" role="alert">
                            <span class="flash-icon"><img src="<?php echo e(asset('images/icons/alert.svg')); ?>" alt=""></span>
                            <span><?php echo e(session('error')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php echo e($slot); ?>

                </main>
            </div>

            <?php if(Auth::user()->role === 'pelanggan'): ?>
                <nav class="asnet-bottom-nav fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-md md:hidden" aria-label="Navigasi portal pelanggan">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('dashboard') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/dashboard.svg')); ?>" class="h-5 w-5" alt=""><span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('customer.invoices.index')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('customer.invoices.*') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/invoice.svg')); ?>" class="h-5 w-5" alt=""><span>Tagihan</span>
                    </a>
                    <a href="<?php echo e(route('customer.payments.index')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('customer.payments.*') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/payment.svg')); ?>" class="h-5 w-5" alt=""><span>Pembayaran</span>
                    </a>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('profile.*') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/customers.svg')); ?>" class="h-5 w-5" alt=""><span>Profil</span>
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="flex min-h-14 w-full flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 hover:text-red-600" aria-label="Keluar">
                            <img src="<?php echo e(asset('images/icons/logout.svg?v=2')); ?>" class="h-5 w-5" alt=""><span>Keluar</span>
                        </button>
                    </form>
                </nav>
            <?php else: ?>
                <nav class="asnet-bottom-nav fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-md md:hidden" aria-label="Navigasi utama">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('dashboard') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/dashboard.svg')); ?>" class="h-5 w-5" alt=""><span>Ringkasan</span>
                    </a>
                    <a href="<?php echo e(route('customers.index')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('customers.*') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/customers.svg')); ?>" class="h-5 w-5" alt=""><span>Pelanggan</span>
                    </a>
                    <?php if(in_array(Auth::user()->role, ['owner', 'admin'], true)): ?>
                        <a href="<?php echo e(route('invoices.index')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('invoices.*') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                            <img src="<?php echo e(asset('images/icons/invoice.svg')); ?>" class="h-5 w-5" alt=""><span>Tagihan</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('optical-alerts.index')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('optical-alerts.*') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                            <img src="<?php echo e(asset('images/icons/alert.svg')); ?>" class="h-5 w-5" alt=""><span>Gangguan</span>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 <?php echo e(request()->routeIs('profile.*') ? 'text-[#026FAF]' : 'hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/settings.svg')); ?>" class="h-5 w-5" alt=""><span>Pengaturan</span>
                    </a>
                </nav>
            <?php endif; ?>

            <div class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm md:hidden" x-show="sidebarOpen" x-transition.opacity.duration.150ms @click="sidebarOpen = false" style="display: none;"></div>
        </div>
        <script>
            (() => {
                const center = document.querySelector('[data-notification-center]');
                if (!center) return;

                const toggle = center.querySelector('[data-notification-toggle]');
                const popover = center.querySelector('[data-notification-popover]');
                const list = center.querySelector('[data-notification-list]');
                const badge = center.querySelector('[data-notification-badge]');
                const summary = center.querySelector('[data-notification-summary]');
                const markAll = center.querySelector('[data-notification-mark-all]');
                const browserButton = center.querySelector('[data-notification-browser]');
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                const feedUrl = <?php echo json_encode(route('notifications.feed'), 15, 512) ?>;
                const readAllUrl = <?php echo json_encode(route('notifications.read-all'), 15, 512) ?>;
                const serviceWorkerUrl = <?php echo json_encode(asset('sw.js'), 15, 512) ?>;
                const notificationIcon = <?php echo json_encode(asset('images/icons/asnet-mark.svg'), 15, 512) ?>;
                let knownIds = new Set();
                let firstLoad = true;
                let serviceWorkerRegistration = null;

                const escapeHtml = (value) => String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');

                const formatNotification = (item) => `
                    <a class="notification-item ${item.read ? '' : 'is-unread'}" href="${escapeHtml(item.url || '#')}" data-notification-id="${escapeHtml(item.id)}">
                        <span class="notification-item-icon notification-level-${escapeHtml(item.level || 'info')}">
                            <img src="${notificationIcon}" alt="">
                        </span>
                        <span class="notification-item-copy">
                            <strong>${escapeHtml(item.title)}</strong>
                            <span>${escapeHtml(item.message)}</span>
                            <small>${escapeHtml(item.created_label || '')}</small>
                        </span>
                    </a>`;

                const render = (items, unreadCount) => {
                    if (!items.length) {
                        list.innerHTML = '<p class="notification-empty">Belum ada notifikasi.</p>';
                    } else {
                        list.innerHTML = items.map(formatNotification).join('');
                    }

                    summary.textContent = unreadCount > 0
                        ? `${unreadCount} notifikasi belum dibaca`
                        : 'Semua notifikasi sudah dibaca';

                    if (unreadCount > 0) {
                        badge.hidden = false;
                        badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                    } else {
                        badge.hidden = true;
                        badge.textContent = '';
                    }
                };

                const showBrowserNotification = async (item) => {
                    if (!('Notification' in window) || Notification.permission !== 'granted') return;

                    try {
                        serviceWorkerRegistration ??= await navigator.serviceWorker.getRegistration();
                        if (serviceWorkerRegistration) {
                            await serviceWorkerRegistration.showNotification(item.title, {
                                body: item.message,
                                icon: notificationIcon,
                                tag: item.id,
                                data: { url: item.url || window.location.href },
                            });
                        } else {
                            new Notification(item.title, { body: item.message, icon: notificationIcon });
                        }
                    } catch (error) {
                        console.warn('Notifikasi browser tidak dapat ditampilkan.', error);
                    }
                };

                const loadNotifications = async () => {
                    try {
                        const response = await fetch(feedUrl, {
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                        });
                        if (!response.ok) return;

                        const data = await response.json();
                        const items = Array.isArray(data.notifications) ? data.notifications : [];
                        if (!firstLoad) {
                            items.filter((item) => !knownIds.has(item.id) && !item.read)
                                .slice(0, 3)
                                .forEach(showBrowserNotification);
                        }
                        knownIds = new Set(items.map((item) => item.id));
                        firstLoad = false;
                        render(items, Number(data.unread_count || 0));
                    } catch (error) {
                        if (firstLoad) list.innerHTML = '<p class="notification-empty">Notifikasi belum dapat dimuat.</p>';
                    }
                };

                toggle.addEventListener('click', async () => {
                    const isHidden = popover.hidden;
                    popover.hidden = !isHidden;
                    toggle.setAttribute('aria-expanded', String(isHidden));
                    if (isHidden) await loadNotifications();
                });

                markAll.addEventListener('click', async () => {
                    await fetch(readAllUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                        credentials: 'same-origin',
                    });
                    await loadNotifications();
                });

                list.addEventListener('click', async (event) => {
                    const item = event.target.closest('[data-notification-id]');
                    if (!item) return;
                    const id = item.dataset.notificationId;
                    await fetch(`<?php echo e(url('/notifications')); ?>/${encodeURIComponent(id)}/read`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                        credentials: 'same-origin',
                    });
                });

                browserButton.addEventListener('click', async () => {
                    if (!('Notification' in window)) {
                        browserButton.querySelector('span').textContent = 'Browser tidak mendukung notifikasi';
                        return;
                    }

                    const permission = await Notification.requestPermission();
                    if (permission !== 'granted') {
                        browserButton.querySelector('span').textContent = 'Izin notifikasi belum diberikan';
                        return;
                    }

                    if ('serviceWorker' in navigator) {
                        serviceWorkerRegistration = await navigator.serviceWorker.register(serviceWorkerUrl);
                    }
                    browserButton.querySelector('span').textContent = 'Notifikasi browser aktif';
                    await showBrowserNotification({
                        title: 'Notifikasi ASNet aktif',
                        message: 'Anda akan menerima pemberitahuan aktivitas terbaru.',
                        id: 'asnet-notification-enabled',
                    });
                });

                document.addEventListener('click', (event) => {
                    if (!center.contains(event.target)) {
                        popover.hidden = true;
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                });

                loadNotifications();
                window.setInterval(loadNotifications, 60000);
            })();
        </script>
    </body>
</html>
<?php /**PATH D:\laragon\www\asnetmanagement-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>