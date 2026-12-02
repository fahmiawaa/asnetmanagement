@php
    $customerGroupOpen = request()->routeIs('customers.*') || request()->routeIs('map.*');
    $billingGroupOpen = request()->routeIs('invoices.*') || request()->routeIs('payments.*');
    $networkGroupOpen = request()->routeIs('pppoe-accounts.*') || request()->routeIs('ont-devices.*') || request()->routeIs('network.*') || request()->routeIs('mikrotik-devices.*') || request()->routeIs('isolation-logs.*') || request()->routeIs('optical-alerts.*') || request()->routeIs('device-tasks.*');
    $reportGroupOpen = request()->routeIs('reports.*') || request()->routeIs('audit-logs.*') || request()->routeIs('operations.*');
    $settingsGroupOpen = request()->routeIs('internet-packages.*') || request()->routeIs('users.*') || request()->routeIs('genieacs.*');
@endphp

<aside
    id="app-sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-800/80 bg-[#090D16] text-slate-300 transition-transform duration-150 ease-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    aria-label="Navigasi utama"
>
    <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-slate-800/80 px-4">
        <a href="{{ route('dashboard') }}" class="flex min-h-[44px] min-w-0 items-center gap-3" aria-label="ASNet Management">
            <img src="{{ asset('images/icons/asnet-sidebar-mark.svg') }}" class="h-8 w-8 shrink-0 brightness-0 invert" alt="ASNet">
            <span class="min-w-0 leading-tight">
                <strong class="block truncate text-sm font-semibold tracking-tight text-white">ASNet Management</strong>
                <small class="mt-0.5 block text-[10px] font-medium uppercase tracking-wider text-slate-500">Billing Console</small>
            </span>
        </a>
        <button type="button" class="grid min-h-[44px] min-w-[44px] shrink-0 place-items-center rounded-lg border border-slate-800 bg-slate-900 text-slate-300 transition-colors duration-150 hover:bg-slate-800 lg:hidden" @click="sidebarOpen = false; $nextTick(() => $refs.menuTrigger?.focus())" x-ref="closeSidebar" aria-label="Tutup navigasi">
            <img src="{{ asset('images/icons/close.svg') }}" class="h-5 w-5 brightness-0 invert" alt="">
        </button>
    </div>

    @if (Auth::user()->role !== 'pelanggan')
        <div class="shrink-0 border-b border-slate-800/80 px-3 py-3">
            <form class="flex min-h-[44px] items-center gap-2 rounded-lg border border-slate-800 bg-white/5 px-3 transition-colors duration-150 focus-within:border-sky-500/40 focus-within:bg-white/10" method="GET" action="{{ route('customers.index') }}">
                <img src="{{ asset('images/icons/search.svg') }}" class="h-4 w-4 shrink-0 brightness-0 invert opacity-50" alt="">
                <input type="search" name="q" placeholder="Cari pelanggan..." aria-label="Cari pelanggan" class="h-11 min-w-0 flex-1 border-0 bg-transparent p-0 text-xs text-slate-100 outline-none placeholder:text-slate-500 focus:border-0 focus:ring-0">
            </form>
        </div>
    @endif

    <div class="min-h-0 flex-1 overflow-y-auto px-3 py-5">
        @if (Auth::user()->role === 'pelanggan')
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Portal Saya</p>
            <nav class="space-y-1" aria-label="Navigasi pelanggan">
                <a href="{{ route('dashboard') }}" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}">
                    <img src="{{ asset('images/icons/dashboard.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Dashboard Saya</span>
                </a>
                <a href="{{ route('customer.invoices.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('customer.invoices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}">
                    <img src="{{ asset('images/icons/invoice.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Invoice Saya</span>
                </a>
                <a href="{{ route('customer.payments.index') }}" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('customer.payments.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}">
                    <img src="{{ asset('images/icons/payment.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Pembayaran Saya</span>
                </a>
            </nav>
        @else
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ringkasan</p>
            <nav class="space-y-1" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-[13px] ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}">
                    <img src="{{ asset('images/icons/dashboard.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt=""><span>Dashboard</span>
                </a>
            </nav>

            <p class="px-3 pb-2 pt-7 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Operasional WiFi</p>
            <nav class="space-y-1" aria-label="Navigasi operasional">
                <div x-data="{ open: @js($customerGroupOpen) }">
                    <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 {{ $customerGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}" @click="open = !open" :aria-expanded="open.toString()">
                        <img src="{{ asset('images/icons/customers.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                        <span class="flex-1">Pelanggan</span>
                        <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </button>
                    <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                        <a href="{{ route('customers.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('customers.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Daftar Pelanggan</a>
                        <a href="{{ route('map.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('map.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Map Pelanggan</a>
                    </div>
                </div>

                @if (in_array(Auth::user()->role, ['owner', 'admin', 'teknisi'], true))
                    <div x-data="{ open: @js($networkGroupOpen) }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 {{ $networkGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/pppoe.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Network</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="{{ route('pppoe-accounts.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('pppoe-accounts.index', 'pppoe-accounts.edit') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Akun PPPoE</a>
                            <a href="{{ route('pppoe-accounts.sessions') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('pppoe-accounts.sessions') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Sesi PPPoE Aktif</a>
                            <a href="{{ route('ont-devices.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('ont-devices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">ONT Devices</a>
                            <a href="{{ route('optical-alerts.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('optical-alerts.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Gangguan</a>
                            <a href="{{ route('device-tasks.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('device-tasks.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Task Perangkat</a>
                            <a href="{{ route('network.topology') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('network.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Topologi PON</a>
                            @if (in_array(Auth::user()->role, ['owner', 'teknisi'], true))
                                <a href="{{ route('mikrotik-devices.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('mikrotik-devices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Perangkat MikroTik</a>
                            @endif
                            <a href="{{ route('isolation-logs.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('isolation-logs.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Log Isolasi</a>
                        </div>
                    </div>
                @endif
            </nav>

            @if (in_array(Auth::user()->role, ['owner', 'admin'], true))
                <p class="px-3 pb-2 pt-7 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Keuangan</p>
                <nav class="space-y-1" aria-label="Navigasi keuangan">
                    <div x-data="{ open: @js($billingGroupOpen) }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 {{ $billingGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/invoice.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Billing</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="{{ route('invoices.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('invoices.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Invoice</a>
                            <a href="{{ route('payments.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('payments.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Pembayaran</a>
                        </div>
                    </div>

                    <div x-data="{ open: @js($reportGroupOpen) }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 {{ $reportGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/report.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Laporan</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="{{ route('reports.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('reports.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Laporan Billing</a>
                            <a href="{{ route('operations.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('operations.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Monitoring Operasional</a>
                            <a href="{{ route('audit-logs.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('audit-logs.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Audit Log</a>
                        </div>
                    </div>
                </nav>
            @endif

            @if (Auth::user()->role === 'owner' || Auth::user()->role === 'admin')
                <p class="px-3 pb-2 pt-7 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Infrastruktur</p>
                <nav class="space-y-1" aria-label="Navigasi pengaturan">
                    <div x-data="{ open: @js($settingsGroupOpen) }">
                        <button type="button" class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 text-left text-[13px] ring-1 ring-inset transition-colors duration-150 {{ $settingsGroupOpen ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-300 ring-transparent hover:bg-white/5 hover:text-white' }}" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/settings.svg') }}" class="h-[18px] w-[18px] shrink-0 brightness-0 invert opacity-70" alt="">
                            <span class="flex-1">Pengaturan</span>
                            <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </button>
                        <div class="ml-4 mt-1 space-y-0.5 border-l border-slate-800 pl-2" x-show="open" style="display: none;">
                            <a href="{{ route('internet-packages.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('internet-packages.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Paket Internet</a>
                            <a href="{{ route('genieacs.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('genieacs.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">GenieACS</a>
                            @if (Auth::user()->role === 'owner')
                                <a href="{{ route('users.index') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-xs ring-1 ring-inset transition-colors duration-150 {{ request()->routeIs('users.*') ? 'bg-sky-500/15 font-medium text-sky-400 ring-sky-500/30' : 'text-slate-400 ring-transparent hover:bg-white/5 hover:text-white' }}">Manajemen User</a>
                            @endif
                        </div>
                    </div>
                </nav>
            @endif
        @endif
    </div>

    <div class="shrink-0 border-t border-slate-800/80 p-3">
        <div class="rounded-xl border border-slate-800 bg-white/5 p-3">
            <div class="flex items-center gap-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-sky-500/15 text-xs font-semibold text-sky-400">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                <span class="min-w-0 flex-1 leading-tight">
                    <strong class="block truncate text-xs font-semibold text-slate-100">{{ Auth::user()->name ?? 'Admin' }}</strong>
                    <small class="mt-1 block truncate text-[11px] text-slate-400">{{ Auth::user()->role === 'pelanggan' ? 'Pelanggan' : ucfirst(Auth::user()->role ?? 'Administrator') }}</small>
                </span>
            </div>

            @if (in_array(Auth::user()->role, ['owner', 'admin'], true))
                <a href="{{ route('invoices.create') }}" class="mt-3 flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-3 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">Buat invoice</a>
            @endif

            <div class="relative mt-2 w-full" data-notification-center>
                <button type="button" class="relative flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 pr-9 text-[11px] font-medium text-slate-300 transition-colors duration-150 hover:bg-white/5 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-400" data-notification-toggle aria-label="Buka notifikasi" aria-expanded="false">
                    <img src="{{ asset('images/icons/notification.svg') }}" class="h-4 w-4 shrink-0 brightness-0 invert opacity-70" alt="">
                    <span class="flex-1 text-left">Notifikasi</span>
                    @if ($unreadNotificationCount > 0)
                        <span data-notification-badge class="absolute right-1 top-1 grid h-4 min-w-[16px] place-items-center rounded-full bg-red-500 px-1 text-[9px] font-semibold leading-none text-white">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                    @endif
                </button>
                <section class="absolute bottom-full left-0 z-[60] mb-2 w-[min(20rem,calc(100vw_-_2rem))] overflow-hidden rounded-xl border border-slate-200 bg-white text-slate-900" data-notification-popover hidden aria-label="Notifikasi">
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
                        <img src="{{ asset('images/icons/notification.svg') }}" class="h-4 w-4" alt="">
                        <span>Aktifkan notifikasi browser</span>
                    </button>
                </section>
            </div>

            <div class="mt-2 flex items-center gap-2 border-t border-slate-800 pt-2">
                <a href="{{ route('profile.edit') }}" class="flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-lg px-2 text-[11px] font-medium text-slate-300 transition-colors duration-150 hover:bg-white/5 hover:text-white">
                    <img src="{{ asset('images/icons/settings.svg') }}" class="h-4 w-4 brightness-0 invert opacity-70" alt=""> Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-[44px] items-center justify-center gap-2 rounded-lg px-3 text-[11px] font-medium text-slate-300 transition-colors duration-150 hover:bg-red-500/10 hover:text-red-400">
                        <img src="{{ asset('images/icons/logout.svg?v=2') }}" class="h-4 w-4 brightness-0 invert opacity-70" alt=""> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
