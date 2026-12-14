<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Area Admin — KirimCepat')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-admin.css') }}">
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
                <div class="kc-sidebar-label">Area Admin</div>
                <nav class="kc-nav" aria-label="Menu Admin">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.dashboard') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a
                        href="{{ route('admin.shipments.index') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.shipments.*') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                            <line x1="12" y1="22.08" x2="12" y2="12"/>
                        </svg>
                        <span>Semua pengiriman</span>
                    </a>

                    <a
                        href="{{ route('admin.couriers.index') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.couriers.*') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Manajemen kurir</span>
                    </a>

                    <a
                        href="{{ route('admin.reports.index') }}"
                        class="kc-nav-link {{ request()->routeIs('admin.reports.*') ? 'kc-nav-link--active' : '' }}"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="20" x2="18" y2="10"/>
                            <line x1="12" y1="20" x2="12" y2="4"/>
                            <line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>
        </div>

        <div>
            <div class="kc-sidebar-card">
                <div class="kc-sidebar-card-title">Pusat operasional</div>
                <p class="kc-sidebar-card-text">
                    Pantau seluruh pengiriman di Jawa Timur, perbarui status, dan tugaskan kurir.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="kc-logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
</body>
</html>
