<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Area Admin — KirimCepat')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-admin.css') }}">
    @stack('styles')
</head>
<body>
<div class="kc-admin-shell">
    <aside id="adminSidebar" class="kc-sidebar">
        <div class="kc-sidebar-top">
            <div class="kc-sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" aria-label="Dashboard Admin KirimCepat">
                    <x-brand-logo variant="orange" />
                </a>
            </div>

            <div>
                <div class="kc-sidebar-label">AREA ADMIN</div>
                <nav class="kc-nav" aria-label="Menu Admin">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.dashboard') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.2"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.2"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.2"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.2"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a
                        href="{{ route('admin.shipments.index') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.shipments.*') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <span>Semua pengiriman</span>
                    </a>

                    <a
                        href="{{ route('admin.reports.index') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.reports.*') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <polyline points="12 7 12 12 15.5 14"/>
                        </svg>
                        <span>Laporan</span>
                    </a>

                    <a
                        href="{{ route('admin.couriers.index') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.couriers.*') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7.5"/>
                            <line x1="20" y1="20" x2="16.4" y2="16.4"/>
                        </svg>
                        <span>Manajemen kurir</span>
                    </a>
                </nav>
            </div>

            <div class="kc-sidebar-card">
                <svg class="kc-sidebar-card-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M9.5 9.4a2.6 2.6 0 0 1 5 .9c0 1.7-2.5 2.2-2.5 3.7"/>
                    <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
                </svg>
                <div class="kc-sidebar-card-title">Pusat operasional</div>
                <p class="kc-sidebar-card-text">
                    Pantau seluruh pengiriman di Jawa Timur.
                </p>
                <a href="{{ route('admin.reports.index') }}" class="kc-sidebar-card-link">
                    <span>Panduan admin</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="kc-logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar akun</span>
                </button>
            </form>

            <div class="kc-sidebar-copy">&copy; {{ date('Y') }} KirimCepat</div>
        </div>
    </aside>

    <div class="kc-main-wrap">
        <header class="kc-topbar">
            <div class="kc-topbar-left">
                <button
                    type="button"
                    class="kc-mobile-toggle"
                    aria-label="Buka menu navigasi"
                    onclick="document.getElementById('adminSidebar').classList.toggle('is-open')"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <div class="kc-breadcrumb">
                    Workspace / <strong>Admin</strong> @yield('breadcrumb')
                </div>
            </div>

            <div class="kc-topbar-right">
                <span class="kc-region-pill">Jawa Timur</span>

                <a href="{{ route('admin.shipments.index') }}" class="kc-bell-btn" aria-label="Notifikasi pengiriman">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </a>

                <div class="kc-admin-user">
                    <div class="kc-admin-name">{{ auth()->user()->name }}</div>
                    <div class="kc-admin-role">Administrator</div>
                </div>
            </div>
        </header>

        <main class="kc-content">
            @if (session('success'))
                <div class="kc-alert kc-alert--success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="kc-alert kc-alert--danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="kc-footer">
            <span>KirimCepat &middot; Pusat kendali operasional Jawa Timur</span>
            <span>Area Manajemen Pengiriman Admin</span>
        </footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
