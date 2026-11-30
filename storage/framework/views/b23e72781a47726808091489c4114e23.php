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
    <body class="bg-slate-50 antialiased">
        <?php
            $unreadNotificationCount = Auth::user()->unreadNotifications()->count();

            $routeName = request()->route()?->getName() ?? 'dashboard';
            $routeTitles = [
                'dashboard' => 'Ringkasan',
                'customers.index' => 'Pelanggan',
                'customers.create' => 'Tambah Pelanggan',
                'customers.show' => 'Detail Pelanggan',
                'customers.edit' => 'Edit Pelanggan',
                'customers.*' => 'Pelanggan',
                'map.index' => 'Peta Pelanggan',
                'invoices.index' => 'Tagihan',
                'invoices.create' => 'Buat Invoice',
                'invoices.show' => 'Detail Invoice',
                'invoices.edit' => 'Edit Invoice',
                'invoices.*' => 'Tagihan',
                'payments.index' => 'Pembayaran',
                'payments.create' => 'Tambah Pembayaran',
                'payments.show' => 'Detail Pembayaran',
                'payments.*' => 'Pembayaran',
                'pppoe-accounts.*' => 'Akun PPPoE',
                'ont-devices.*' => 'Perangkat ONT',
                'optical-alerts.*' => 'Gangguan Optik',
                'device-tasks.*' => 'Task Perangkat',
                'network.*' => 'Topologi PON',
                'mikrotik-devices.*' => 'Perangkat MikroTik',
                'isolation-logs.*' => 'Log Isolasi',
                'reports.*' => 'Laporan Billing',
                'operations.*' => 'Monitoring Operasional',
                'audit-logs.*' => 'Audit Log',
                'internet-packages.*' => 'Paket Internet',
                'genieacs.*' => 'GenieACS',
                'users.*' => 'Manajemen User',
                'profile.*' => 'Profil',
                'customer.dashboard' => 'Dashboard Saya',
                'customer.invoices.*' => 'Tagihan Saya',
                'customer.payments.*' => 'Pembayaran Saya',
                'notifications.*' => 'Notifikasi',
            ];

            $pageTitle = $routeTitles[$routeName] ?? null;
            if ($pageTitle === null) {
                foreach ($routeTitles as $pattern => $label) {
                    if (str_ends_with($pattern, '.*') && request()->routeIs($pattern)) {
                        $pageTitle = $label;
                        break;
                    }
                }
            }

            if (isset($page_title)) {
                $pageTitle = trim(preg_replace('/\s+/', ' ', strip_tags((string) $page_title)));
            } elseif (isset($header)) {
                $headerTitle = trim(preg_replace('/\s+/', ' ', strip_tags((string) $header)));
                if ($headerTitle !== '') {
                    $pageTitle = $headerTitle;
                }
            }

            if ($pageTitle === null || $pageTitle === '') {
                $segment = \Illuminate\Support\Str::afterLast($routeName, '.');
                $segment = $segment === 'index' ? \Illuminate\Support\Str::beforeLast($routeName, '.') : $segment;
                $pageTitle = $segment === '' ? 'Halaman' : \Illuminate\Support\Str::headline($segment);
            }
        ?>
        <div class="min-h-screen bg-slate-50 text-slate-900 lg:pl-64" x-data="{ sidebarOpen: false }">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="min-w-0">
                <header class="sticky top-0 z-30 h-16 border-b border-slate-200/90 bg-[#090D16] text-white backdrop-blur lg:bg-white/95 lg:text-slate-900">
                    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                        <div class="flex min-w-0 items-center gap-3">
                            <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-[44px] items-center gap-2 lg:hidden" aria-label="ASNet Management">
                                <img src="<?php echo e(asset('images/icons/asnet-mark.svg')); ?>" class="h-7 w-7 brightness-0 invert" alt="">
                                <strong class="text-sm font-semibold tracking-tight">ASNet</strong>
                            </a>
                            <button type="button" class="grid min-h-[44px] min-w-[44px] shrink-0 place-items-center rounded-lg border border-slate-800 bg-slate-900 text-slate-200 transition-colors duration-150 hover:bg-slate-800 lg:hidden" @click="sidebarOpen = true" aria-label="Buka navigasi">
                                <img src="<?php echo e(asset('images/icons/menu.svg')); ?>" class="h-5 w-5 brightness-0 invert" alt="">
                            </button>
                            <div class="hidden min-w-0 items-center gap-4 lg:flex">
                                <div class="min-w-0 truncate">
                                    <h1 class="truncate text-xl font-semibold tracking-tight text-slate-900"><?php echo e($pageTitle); ?></h1>
                                </div>
                                <time datetime="<?php echo e(now()->toDateString()); ?>" class="shrink-0 border-l border-slate-200 pl-4 font-mono text-[11px] tabular-nums text-slate-500"><?php echo e(now()->translatedFormat('D, d M Y')); ?></time>
                            </div>
                        </div>

                        <?php if(Auth::user()->role !== 'pelanggan'): ?>
                            <form class="hidden min-w-0 items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 transition-colors duration-150 focus-within:border-sky-600 focus-within:bg-white lg:flex lg:w-72" method="GET" action="<?php echo e(route('customers.index')); ?>">
                                <img src="<?php echo e(asset('images/icons/search.svg')); ?>" class="h-4 w-4 shrink-0 opacity-60" alt="">
                                <input type="search" name="q" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" class="h-11 min-w-0 flex-1 border-0 bg-transparent p-0 text-xs text-slate-900 outline-none placeholder:text-slate-400 focus:border-0 focus:ring-0">
                            </form>
                        <?php endif; ?>

                        <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                            <?php if(isset($actions)): ?>
                                <?php echo e($actions); ?>

                            <?php endif; ?>

                            <?php if(in_array(Auth::user()->role, ['owner', 'admin'], true)): ?>
                                <a href="<?php echo e(route('invoices.create')); ?>" class="hidden min-h-[44px] items-center rounded-lg bg-[#026FAF] px-3 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91] lg:inline-flex">Buat invoice</a>
                            <?php endif; ?>

                            <div class="relative" data-notification-center>
                                <button type="button" class="relative grid h-11 w-11 place-items-center rounded-lg border border-slate-800 bg-slate-900 text-slate-300 transition-colors duration-150 hover:bg-slate-800 lg:border-slate-200 lg:bg-white lg:text-slate-700 lg:hover:bg-slate-100" data-notification-toggle aria-label="Buka notifikasi" aria-expanded="false">
                                    <img src="<?php echo e(asset('images/icons/notification.svg')); ?>" class="h-5 w-5 brightness-0 invert lg:brightness-100 lg:invert-0" alt="">
                                    <?php if($unreadNotificationCount > 0): ?>
                                        <span data-notification-badge class="absolute right-1 top-1 grid h-4 min-w-[16px] place-items-center rounded-full bg-red-500 px-1 text-[9px] font-semibold leading-none text-white"><?php echo e($unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount); ?></span>
                                    <?php endif; ?>
                                </button>
                                <section class="absolute right-0 top-full z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white text-slate-900" data-notification-popover hidden aria-label="Notifikasi">
                                    <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-4 py-3">
                                        <div class="min-w-0">
                                            <strong class="block text-sm font-semibold text-slate-900">Notifikasi</strong>
                                            <small class="mt-1 block text-[11px] text-slate-400" data-notification-summary>Memuat notifikasi...</small>
                                        </div>
                                        <button type="button" class="min-h-[44px] px-1 text-[11px] font-semibold text-[#026FAF] hover:underline" data-notification-mark-all> Tandai semua dibaca </button>
                                    </div>
                                    <div class="max-h-80 overflow-auto" data-notification-list>
                                        <p class="notification-empty px-4 py-6 text-center text-xs text-slate-400">Memuat notifikasi...</p>
                                    </div>
                                    <button type="button" class="flex min-h-[44px] w-full items-center justify-center gap-2 border-t border-slate-200 px-4 text-xs font-medium text-[#026FAF] transition-colors duration-150 hover:bg-slate-50" data-notification-browser>
                                        <img src="<?php echo e(asset('images/icons/notification.svg')); ?>" class="h-4 w-4" alt="">
                                        <span>Aktifkan notifikasi browser</span>
                                    </button>
                                </section>
                            </div>

                            <a href="<?php echo e(route('profile.edit')); ?>" class="flex min-h-[44px] items-center gap-2 rounded-lg px-1.5 text-slate-200 transition-colors duration-150 hover:bg-white/10 sm:px-2 lg:text-slate-900 lg:hover:bg-slate-100" aria-label="Buka profil dan pengaturan akun">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-800 text-[11px] font-semibold text-slate-200 lg:bg-slate-100 lg:text-slate-700"><?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?></span>
                                <span class="hidden min-w-0 text-left leading-tight lg:block">
                                    <strong class="block truncate text-xs font-semibold text-slate-900"><?php echo e(Auth::user()->name ?? 'Admin'); ?></strong>
                                    <small class="mt-0.5 block truncate text-[10px] text-slate-400"><?php echo e(Auth::user()->role === 'pelanggan' ? 'Pelanggan' : ucfirst(Auth::user()->role ?? 'Administrator')); ?></small>
                                </span>
                                <img class="hidden h-4 w-4 opacity-60 lg:block" src="<?php echo e(asset('images/icons/chevron-down.svg')); ?>" alt="">
                            </a>
                        </div>
                    </div>
                </header>

                <main class="mx-auto w-full max-w-7xl px-4 py-6 pb-24 sm:px-6 lg:px-8 lg:pb-6">
                    <?php if(session('success')): ?>
                        <div class="mb-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-700" role="status">
                            <img src="<?php echo e(asset('images/icons/check.svg')); ?>" class="h-4 w-4 shrink-0" alt="">
                            <span><?php echo e(session('success')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="mb-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" role="alert">
                            <img src="<?php echo e(asset('images/icons/alert.svg')); ?>" class="h-4 w-4 shrink-0" alt="">
                            <span><?php echo e(session('error')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php echo e($slot); ?>

                </main>
            </div>

            <?php if(Auth::user()->role === 'pelanggan'): ?>
                <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 border-t border-slate-200 bg-white pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Navigasi portal pelanggan">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('dashboard') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/dashboard.svg')); ?>" class="h-5 w-5" alt=""><span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('customer.invoices.index')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('customer.invoices.*') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/invoice.svg')); ?>" class="h-5 w-5" alt=""><span>Tagihan</span>
                    </a>
                    <a href="<?php echo e(route('customer.payments.index')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('customer.payments.*') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/payment.svg')); ?>" class="h-5 w-5" alt=""><span>Pembayaran</span>
                    </a>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('profile.*') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/customers.svg')); ?>" class="h-5 w-5" alt=""><span>Profil</span>
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="flex min-h-[56px] w-full flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 hover:text-red-600" aria-label="Keluar">
                            <img src="<?php echo e(asset('images/icons/logout.svg?v=2')); ?>" class="h-5 w-5" alt=""><span>Keluar</span>
                        </button>
                    </form>
                </nav>
            <?php else: ?>
                <nav class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white pb-[env(safe-area-inset-bottom)] lg:hidden" aria-label="Navigasi utama">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('dashboard') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/dashboard.svg')); ?>" class="h-5 w-5" alt=""><span>Ringkasan</span>
                    </a>
                    <a href="<?php echo e(route('customers.index')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('customers.*') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/customers.svg')); ?>" class="h-5 w-5" alt=""><span>Pelanggan</span>
                    </a>
                    <?php if(in_array(Auth::user()->role, ['owner', 'admin'], true)): ?>
                        <a href="<?php echo e(route('invoices.index')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('invoices.*') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                            <img src="<?php echo e(asset('images/icons/invoice.svg')); ?>" class="h-5 w-5" alt=""><span>Tagihan</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('optical-alerts.index')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('optical-alerts.*') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                            <img src="<?php echo e(asset('images/icons/alert.svg')); ?>" class="h-5 w-5" alt=""><span>Gangguan</span>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[10px] font-medium <?php echo e(request()->routeIs('profile.*') ? 'bg-sky-50 text-[#026FAF]' : 'text-slate-500 hover:text-slate-900'); ?>">
                        <img src="<?php echo e(asset('images/icons/settings.svg')); ?>" class="h-5 w-5" alt=""><span>Pengaturan</span>
                    </a>
                </nav>
            <?php endif; ?>

            <div class="fixed inset-0 z-40 bg-[#090D16]/80 lg:hidden" x-show="sidebarOpen" x-transition.opacity.duration.150ms @click="sidebarOpen = false" style="display: none;"></div>
        </div>
        <script>
            (() => {
                const center = document.querySelector('[data-notification-center]');
                if (!center) return;

                const toggle = center.querySelector('[data-notification-toggle]');
                const popover = center.querySelector('[data-notification-popover]');
                const list = center.querySelector('[data-notification-list]');
                const badgeClass = 'absolute right-1 top-1 grid h-4 min-w-[16px] place-items-center rounded-full bg-red-500 px-1 text-[9px] font-semibold leading-none text-white';

                const syncBadge = (unreadCount) => {
                    let badge = center.querySelector('[data-notification-badge]');

                    if (unreadCount > 0) {
                        if (!badge) {
                            badge = document.createElement('span');
                            badge.setAttribute('data-notification-badge', '');
                            badge.className = badgeClass;
                            toggle.appendChild(badge);
                        }
                        badge.hidden = false;
                        badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                        return;
                    }

                    if (badge) badge.remove();
                };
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
                    <a class="notification-item flex min-h-[44px] items-start gap-3 border-b border-slate-100 px-4 py-3 text-slate-900 transition-colors duration-150 hover:bg-slate-50 ${item.read ? '' : 'bg-sky-50'}" href="${escapeHtml(item.url || '#')}" data-notification-id="${escapeHtml(item.id)}">
                        <span class="notification-item-icon grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-sky-50 notification-level-${escapeHtml(item.level || 'info')}">
                            <img src="${notificationIcon}" class="h-4 w-4" alt="">
                        </span>
                        <span class="min-w-0 flex-1">
                            <strong class="block text-xs font-semibold text-slate-900">${escapeHtml(item.title)}</strong>
                            <span class="mt-1 block text-xs text-slate-600">${escapeHtml(item.message)}</span>
                            <small class="mt-1 block text-[10px] text-slate-400">${escapeHtml(item.created_label || '')}</small>
                        </span>
                    </a>`;

                const render = (items, unreadCount) => {
                    if (!items.length) {
                        list.innerHTML = '<p class="notification-empty px-4 py-6 text-center text-xs text-slate-400">Belum ada notifikasi.</p>';
                    } else {
                        list.innerHTML = items.map(formatNotification).join('');
                    }

                    summary.textContent = unreadCount > 0
                        ? `${unreadCount} notifikasi belum dibaca`
                        : 'Semua notifikasi sudah dibaca';

                    syncBadge(unreadCount);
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
                        if (firstLoad) list.innerHTML = '<p class="notification-empty px-4 py-6 text-center text-xs text-slate-400">Notifikasi belum dapat dimuat.</p>';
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
                    await loadNotifications();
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