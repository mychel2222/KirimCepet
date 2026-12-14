<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — KirimCepat')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-auth.css') }}">
</head>
<body class="kc-dash-body">
<header class="kc-dash-header">
    <div class="kc-dash-header-inner">
        <div class="kc-dash-header-left">
            <a href="{{ route('home') }}" aria-label="Beranda KirimCepat">
                <x-brand-logo variant="orange" />
            </a>
            <span class="kc-role-badge {{ ($roleBadge ?? 'customer') === 'admin' ? 'kc-role-badge--admin' : 'kc-role-badge--customer' }}">
                @yield('role-label', 'Area Pengguna')
            </span>
        </div>

        <div class="kc-dash-header-right">
            <div class="kc-user-meta">
                <div class="kc-user-name">{{ auth()->user()->name }}</div>
                <div class="kc-user-email">{{ auth()->user()->email }}</div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="kc-btn-logout">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar akun</span>
                </button>
            </form>
        </div>
    </div>
</header>

<main class="kc-dash-main">
    @yield('content')
</main>

<footer class="kc-dash-footer">
    <span>KirimCepat &middot; Ekspedisi andalan Jawa Timur</span>
    <span>&copy; {{ date('Y') }} KirimCepat</span>
</footer>
</body>
</html>

