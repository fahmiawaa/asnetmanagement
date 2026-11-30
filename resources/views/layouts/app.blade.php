<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/icons/asnet-mark.svg') }}">
        <title>{{ config('app.name', 'ASNet Billing') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @php
            $unreadNotificationCount = Auth::user()->unreadNotifications()->count();
        @endphp
        <div class="asnet-shell min-h-screen bg-slate-50 text-slate-900" x-data="{ sidebarOpen: false }">
            @include('layouts.navigation')

            <div class="min-w-0 md:pl-60">
                <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white/80 px-4 backdrop-blur-md sm:px-6">
                    <div class="flex min-w-0 items-center gap-3">
                        <button type="button" class="grid h-11 w-11 shrink-0 place-items-center rounded-md border border-slate-200 bg-white text-slate-700 transition-colors duration-150 hover:bg-slate-100 md:hidden" @click="sidebarOpen = true" aria-label="Buka navigasi">
                            <img src="{{ asset('images/icons/menu.svg') }}" class="h-5 w-5" alt="">
                        </button>
                        <div class="asnet-topbar-heading min-w-0 truncate text-slate-900 [&_h1]:text-xl [&_h1]:font-semibold [&_h1]:tracking-tight [&_h2]:text-xl [&_h2]:font-semibold [&_h2]:tracking-tight">
                            @isset($header)
                                {{ $header }}
                            @else
                                <h1 class="truncate text-xl font-semibold tracking-tight text-slate-900">{{ \Illuminate\Support\Str::headline(\Illuminate\Support\Str::afterLast(request()->route()?->getName() ?? 'dashboard', '.')) }}</h1>
                            @endisset
                        </div>
                    </div>

                    @if (Auth::user()->role !== 'pelanggan')
                        <form class="hidden min-w-0 items-center gap-2 rounded-md border border-slate-200 bg-slate-50 px-3 transition-colors duration-150 focus-within:border-[#026FAF] md:flex lg:w-72" method="GET" action="{{ route('customers.index') }}">
                            <img src="{{ asset('images/icons/search.svg') }}" class="h-4 w-4 shrink-0 opacity-60" alt="">
                            <input type="search" name="q" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" class="h-10 min-w-0 flex-1 bg-transparent text-xs text-slate-900 outline-none placeholder:text-slate-400">
                        </form>
                    @endif

                    <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                        @if (in_array(Auth::user()->role, ['owner', 'admin'], true))
                            <a href="{{ route('invoices.create') }}" class="hidden min-h-11 items-center rounded-md bg-[#026FAF] px-3 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91] lg:inline-flex">Buat invoice</a>
                        @endif

                        <div class="topbar-notification-wrap relative" data-notification-center>
                            <button type="button" class="topbar-notification grid h-11 w-11 place-items-center rounded-md border border-slate-200 bg-white text-slate-600 transition-colors duration-150 hover:bg-slate-100" data-notification-toggle aria-label="Buka notifikasi" aria-expanded="false">
                                <img src="{{ asset('images/icons/notification.svg') }}" class="h-5 w-5" alt="">
                                <span data-notification-badge @if ($unreadNotificationCount === 0) hidden @endif>{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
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
                                    <img src="{{ asset('images/icons/notification.svg') }}" alt="">
                                    <span>Aktifkan notifikasi browser</span>
                                </button>
                            </section>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="flex min-h-11 items-center gap-2 rounded-md px-1.5 transition-colors duration-150 hover:bg-slate-100 sm:px-2" aria-label="Buka profil dan pengaturan akun">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-700">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                            <span class="hidden min-w-0 text-left leading-tight lg:block">
                                <strong class="block truncate text-xs font-semibold text-slate-900">{{ Auth::user()->name ?? 'Admin' }}</strong>
                                <small class="mt-0.5 block truncate text-[10px] text-slate-400">{{ Auth::user()->role === 'pelanggan' ? 'Pelanggan' : ucfirst(Auth::user()->role ?? 'Administrator') }}</small>
                            </span>
                            <img class="hidden h-4 w-4 opacity-60 lg:block" src="{{ asset('images/icons/chevron-down.svg') }}" alt="">
                        </a>
                    </div>
                </header>

                <main class="app-content asnet-content mx-auto w-full">
                    @if (session('success'))
                        <div class="flash flash-success" role="status">
                            <span class="flash-icon"><img src="{{ asset('images/icons/check.svg') }}" alt=""></span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="flash flash-error" role="alert">
                            <span class="flash-icon"><img src="{{ asset('images/icons/alert.svg') }}" alt=""></span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>

            @if (Auth::user()->role === 'pelanggan')
                <nav class="asnet-bottom-nav fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-md md:hidden" aria-label="Navigasi portal pelanggan">
                    <a href="{{ route('dashboard') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                        <img src="{{ asset('images/icons/dashboard.svg') }}" class="h-5 w-5" alt=""><span>Dashboard</span>
                    </a>
                    <a href="{{ route('customer.invoices.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('customer.invoices.*') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                        <img src="{{ asset('images/icons/invoice.svg') }}" class="h-5 w-5" alt=""><span>Tagihan</span>
                    </a>
                    <a href="{{ route('customer.payments.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('customer.payments.*') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                        <img src="{{ asset('images/icons/payment.svg') }}" class="h-5 w-5" alt=""><span>Pembayaran</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('profile.*') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                        <img src="{{ asset('images/icons/customers.svg') }}" class="h-5 w-5" alt=""><span>Profil</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex min-h-14 w-full flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 hover:text-red-600" aria-label="Keluar">
                            <img src="{{ asset('images/icons/logout.svg?v=2') }}" class="h-5 w-5" alt=""><span>Keluar</span>
                        </button>
                    </form>
                </nav>
            @else
                <nav class="asnet-bottom-nav fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-md md:hidden" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                        <img src="{{ asset('images/icons/dashboard.svg') }}" class="h-5 w-5" alt=""><span>Ringkasan</span>
                    </a>
                    <a href="{{ route('customers.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('customers.*') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                        <img src="{{ asset('images/icons/customers.svg') }}" class="h-5 w-5" alt=""><span>Pelanggan</span>
                    </a>
                    @if (in_array(Auth::user()->role, ['owner', 'admin'], true))
                        <a href="{{ route('invoices.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('invoices.*') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                            <img src="{{ asset('images/icons/invoice.svg') }}" class="h-5 w-5" alt=""><span>Tagihan</span>
                        </a>
                    @else
                        <a href="{{ route('optical-alerts.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('optical-alerts.*') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                            <img src="{{ asset('images/icons/alert.svg') }}" class="h-5 w-5" alt=""><span>Gangguan</span>
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 text-[10px] font-medium text-slate-500 transition-colors duration-150 {{ request()->routeIs('profile.*') ? 'text-[#026FAF]' : 'hover:text-slate-900' }}">
                        <img src="{{ asset('images/icons/settings.svg') }}" class="h-5 w-5" alt=""><span>Pengaturan</span>
                    </a>
                </nav>
            @endif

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
                const feedUrl = @json(route('notifications.feed'));
                const readAllUrl = @json(route('notifications.read-all'));
                const serviceWorkerUrl = @json(asset('sw.js'));
                const notificationIcon = @json(asset('images/icons/asnet-mark.svg'));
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
                    await fetch(`{{ url('/notifications') }}/${encodeURIComponent(id)}/read`, {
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
