@php
    $customerGroupOpen = request()->routeIs('customers.*') || request()->routeIs('map.*');
    $billingGroupOpen = request()->routeIs('invoices.*') || request()->routeIs('payments.*');
    $networkGroupOpen = request()->routeIs('pppoe-accounts.*') || request()->routeIs('ont-devices.*') || request()->routeIs('network.*') || request()->routeIs('mikrotik-devices.*') || request()->routeIs('isolation-logs.*') || request()->routeIs('optical-alerts.*') || request()->routeIs('device-tasks.*');
    $reportGroupOpen = request()->routeIs('reports.*') || request()->routeIs('audit-logs.*') || request()->routeIs('operations.*');
    $settingsGroupOpen = request()->routeIs('internet-packages.*') || request()->routeIs('users.*') || request()->routeIs('genieacs.*');
@endphp

<aside
    class="asnet-sidebar fixed inset-y-0 left-0 z-50 flex w-60 flex-col border-r border-slate-200 bg-white transition-transform duration-150 ease-out md:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    aria-label="Navigasi utama"
>
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 px-4">
        <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2.5 rounded-md text-slate-900">
            <img src="{{ asset('images/icons/asnet-sidebar-mark.svg') }}" class="h-8 w-8 shrink-0" alt="ASNet">
            <span class="flex min-w-0 flex-col leading-tight">
                <strong class="text-[15px] font-semibold tracking-tight">ASNet</strong>
                <small class="text-[10px] font-medium uppercase tracking-wider text-slate-400">Billing Management</small>
            </span>
        </a>
        <button type="button" class="grid h-11 w-11 shrink-0 place-items-center rounded-md text-slate-500 hover:bg-slate-100 md:hidden" @click="sidebarOpen = false" aria-label="Tutup navigasi">
            <img src="{{ asset('images/icons/close.svg') }}" class="h-5 w-5" alt="">
        </button>
    </div>

    <div class="min-h-0 flex-1 overflow-y-auto px-3 py-5">
        @if (Auth::user()->role === 'pelanggan')
            <p class="px-2 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Portal Saya</p>
            <nav class="space-y-1" aria-label="Navigasi pelanggan">
                <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2.5 rounded-md px-2.5 text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100 {{ request()->routeIs('dashboard') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">
                    <img src="{{ asset('images/icons/dashboard.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                    <span>Dashboard Saya</span>
                </a>
                <a href="{{ route('customer.invoices.index') }}" class="flex min-h-11 items-center gap-2.5 rounded-md px-2.5 text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100 {{ request()->routeIs('customer.invoices.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">
                    <img src="{{ asset('images/icons/invoice.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                    <span>Invoice Saya</span>
                </a>
                <a href="{{ route('customer.payments.index') }}" class="flex min-h-11 items-center gap-2.5 rounded-md px-2.5 text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100 {{ request()->routeIs('customer.payments.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">
                    <img src="{{ asset('images/icons/payment.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                    <span>Pembayaran Saya</span>
                </a>
            </nav>
        @else
            <p class="px-2 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Utama</p>
            <nav class="space-y-1" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2.5 rounded-md px-2.5 text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100 {{ request()->routeIs('dashboard') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">
                    <img src="{{ asset('images/icons/dashboard.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                    <span>Dashboard</span>
                </a>
            </nav>

            <p class="px-2 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operasional</p>
            <nav class="space-y-1" aria-label="Navigasi operasional">
                <div x-data="{ open: @js($customerGroupOpen) }">
                    <button type="button" class="flex min-h-11 w-full items-center gap-2.5 rounded-md px-2.5 text-left text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100" :class="open ? 'bg-slate-50 text-slate-900' : ''" @click="open = !open" :aria-expanded="open.toString()">
                        <img src="{{ asset('images/icons/customers.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                        <span class="flex-1">Pelanggan</span>
                        <span class="text-[15px] leading-none text-slate-400 transition-transform duration-150" :class="{ 'rotate-180': open }">⌄</span>
                    </button>
                    <div class="ml-3 mt-1 space-y-0.5 border-l border-slate-200 pl-3" x-cloak x-show="open" x-transition>
                        <a href="{{ route('customers.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('customers.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Daftar Pelanggan</a>
                        <a href="{{ route('map.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('map.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Map Pelanggan</a>
                    </div>
                </div>

                @if (in_array(Auth::user()->role, ['owner', 'admin'], true))
                    <div x-data="{ open: @js($billingGroupOpen) }">
                        <button type="button" class="flex min-h-11 w-full items-center gap-2.5 rounded-md px-2.5 text-left text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100" :class="open ? 'bg-slate-50 text-slate-900' : ''" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/invoice.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                            <span class="flex-1">Billing</span>
                            <span class="text-[15px] leading-none text-slate-400 transition-transform duration-150" :class="{ 'rotate-180': open }">⌄</span>
                        </button>
                        <div class="ml-3 mt-1 space-y-0.5 border-l border-slate-200 pl-3" x-cloak x-show="open" x-transition>
                            <a href="{{ route('invoices.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('invoices.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Invoice</a>
                            <a href="{{ route('payments.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('payments.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Pembayaran</a>
                        </div>
                    </div>
                @endif

                @if (in_array(Auth::user()->role, ['owner', 'admin', 'teknisi'], true))
                    <div x-data="{ open: @js($networkGroupOpen) }">
                        <button type="button" class="flex min-h-11 w-full items-center gap-2.5 rounded-md px-2.5 text-left text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100" :class="open ? 'bg-slate-50 text-slate-900' : ''" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/pppoe.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                            <span class="flex-1">Network</span>
                            <span class="text-[15px] leading-none text-slate-400 transition-transform duration-150" :class="{ 'rotate-180': open }">⌄</span>
                        </button>
                        <div class="ml-3 mt-1 space-y-0.5 border-l border-slate-200 pl-3" x-cloak x-show="open" x-transition>
                            <a href="{{ route('pppoe-accounts.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('pppoe-accounts.index', 'pppoe-accounts.edit') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Akun PPPoE</a>
                            <a href="{{ route('pppoe-accounts.sessions') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('pppoe-accounts.sessions') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Sesi PPPoE Aktif</a>
                            <a href="{{ route('ont-devices.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('ont-devices.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">ONT Devices</a>
                            <a href="{{ route('optical-alerts.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('optical-alerts.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Gangguan</a>
                            <a href="{{ route('device-tasks.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('device-tasks.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Task Perangkat</a>
                            <a href="{{ route('network.topology') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('network.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Topologi PON</a>
                            @if (in_array(Auth::user()->role, ['owner', 'teknisi'], true))
                                <a href="{{ route('mikrotik-devices.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('mikrotik-devices.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Perangkat MikroTik</a>
                            @endif
                            <a href="{{ route('isolation-logs.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('isolation-logs.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Log Isolasi</a>
                        </div>
                    </div>
                @endif

                @if (in_array(Auth::user()->role, ['owner', 'admin'], true))
                    <div x-data="{ open: @js($reportGroupOpen) }">
                        <button type="button" class="flex min-h-11 w-full items-center gap-2.5 rounded-md px-2.5 text-left text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100" :class="open ? 'bg-slate-50 text-slate-900' : ''" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/report.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                            <span class="flex-1">Laporan</span>
                            <span class="text-[15px] leading-none text-slate-400 transition-transform duration-150" :class="{ 'rotate-180': open }">⌄</span>
                        </button>
                        <div class="ml-3 mt-1 space-y-0.5 border-l border-slate-200 pl-3" x-cloak x-show="open" x-transition>
                            <a href="{{ route('reports.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('reports.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Laporan Billing</a>
                            <a href="{{ route('operations.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('operations.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Monitoring Operasional</a>
                            <a href="{{ route('audit-logs.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('audit-logs.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Audit Log</a>
                        </div>
                    </div>
                @endif
            </nav>

            @if (Auth::user()->role === 'owner' || Auth::user()->role === 'admin')
                <p class="px-2 pb-2 pt-6 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pengaturan</p>
                <nav class="space-y-1" aria-label="Navigasi pengaturan">
                    <div x-data="{ open: @js($settingsGroupOpen) }">
                        <button type="button" class="flex min-h-11 w-full items-center gap-2.5 rounded-md px-2.5 text-left text-[13px] text-slate-600 transition-colors duration-150 hover:bg-slate-100" :class="open ? 'bg-slate-50 text-slate-900' : ''" @click="open = !open" :aria-expanded="open.toString()">
                            <img src="{{ asset('images/icons/settings.svg') }}" class="h-[18px] w-[18px] shrink-0 opacity-70" alt="">
                            <span class="flex-1">Pengaturan</span>
                            <span class="text-[15px] leading-none text-slate-400 transition-transform duration-150" :class="{ 'rotate-180': open }">⌄</span>
                        </button>
                        <div class="ml-3 mt-1 space-y-0.5 border-l border-slate-200 pl-3" x-cloak x-show="open" x-transition>
                            <a href="{{ route('internet-packages.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('internet-packages.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Paket Internet</a>
                            <a href="{{ route('genieacs.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('genieacs.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">GenieACS</a>
                            @if (Auth::user()->role === 'owner')
                                <a href="{{ route('users.index') }}" class="flex min-h-11 items-center rounded-md px-2.5 text-xs text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('users.*') ? 'bg-sky-50 font-medium text-[#026FAF]' : '' }}">Manajemen User</a>
                            @endif
                        </div>
                    </div>
                </nav>
            @endif
        @endif
    </div>

    <div class="shrink-0 border-t border-slate-200 p-3">
        <div class="flex items-center gap-2.5 rounded-md px-2 py-2">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-sky-50 text-xs font-semibold text-[#026FAF]">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
            <span class="min-w-0 flex-1 leading-tight">
                <strong class="block truncate text-xs font-semibold text-slate-900">{{ Auth::user()->name ?? 'Admin' }}</strong>
                <small class="mt-1 block truncate text-[11px] text-slate-400">{{ Auth::user()->role === 'pelanggan' ? 'Pelanggan' : ucfirst(Auth::user()->role ?? 'Administrator') }}</small>
            </span>
        </div>
        <div class="mt-1 flex items-center gap-1">
            <a href="{{ route('profile.edit') }}" class="flex min-h-11 flex-1 items-center justify-center gap-2 rounded-md px-2 text-[11px] font-medium text-slate-500 transition-colors duration-150 hover:bg-slate-100 hover:text-slate-900">
                <img src="{{ asset('images/icons/settings.svg') }}" class="h-4 w-4" alt=""> Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex min-h-11 items-center justify-center gap-2 rounded-md px-3 text-[11px] font-medium text-slate-500 transition-colors duration-150 hover:bg-red-50 hover:text-red-600">
                    <img src="{{ asset('images/icons/logout.svg?v=2') }}" class="h-4 w-4" alt=""> Keluar
                </button>
            </form>
        </div>
    </div>
</aside>
