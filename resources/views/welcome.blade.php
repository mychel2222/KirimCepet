<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KirimCepat — Ekspedisi Andalan Jawa Timur</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-auth.css') }}">
</head>
<body class="kc-home-body">
<header class="kc-home-nav">
    <div class="kc-home-nav-inner">
        <a href="{{ route('home') }}" aria-label="Beranda KirimCepat">
            <x-brand-logo variant="orange" />
        </a>

        <nav class="kc-home-nav-actions" aria-label="Navigasi utama">
            @auth
                <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="kc-btn-nav-primary">
                    <span>Buka Dashboard</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="kc-btn-outline">Keluar akun</button>
                </form>
            @else
                <a href="{{ route('admin.login') }}" class="kc-btn-ghost">Portal Admin</a>
                <a href="{{ route('login') }}" class="kc-btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="kc-btn-nav-primary">
                    <span>Buat akun</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            @endauth
        </nav>
    </div>
</header>

<main class="kc-home-main">
    <section class="kc-home-hero">
        <div>
            <span class="kc-home-pill">Ekspedisi Andalan Jawa Timur</span>
            <h1 class="kc-home-title">
                Kirim paket jadi lebih cepat &amp; <span>tenang.</span>
            </h1>
            <p class="kc-home-desc">
                Solusi pengiriman terpercaya ke seluruh Jawa Timur. Satu akun untuk mengelola kebutuhan pengiriman pelanggan serta kendali operasional administrator.
            </p>

            <div class="kc-home-cta">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="kc-btn-nav-primary">
                        <span>Masuk ke Dashboard</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="kc-btn-nav-primary">
                        <span>Masuk Pelanggan</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('register') }}" class="kc-btn-outline">Daftar Akun Baru</a>
                    <a href="{{ route('admin.login') }}" class="kc-btn-outline">Login Admin</a>
                @endauth
            </div>
        </div>

        <aside class="kc-home-access-card">
            <div>
                <p class="kc-eyebrow">Akses Portal</p>
                <h2 style="font-size:1.25rem;font-weight:800;letter-spacing:-0.02em;margin-top:0.25rem;">
                    Pilih halaman autentikasi
                </h2>
                <p style="font-size:0.875rem;color:#64748B;margin-top:0.25rem;">
                    Arahkan sesi sesuai peran akun Anda di KirimCepat.
                </p>
            </div>

            @auth
                <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="kc-portal-link">
                    <div>
                        <div class="kc-portal-title">Dashboard {{ auth()->user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}</div>
                        <div class="kc-portal-desc">Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->email }})</div>
                    </div>
                    <span class="kc-portal-arrow" aria-hidden="true">&rarr;</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="kc-portal-link">
                    <div>
                        <div class="kc-portal-title">Login Pelanggan</div>
                        <div class="kc-portal-desc">Masuk dengan akun pelanggan atau admin ke dashboard masing-masing.</div>
                    </div>
                    <span class="kc-portal-arrow" aria-hidden="true">&rarr;</span>
                </a>

                <a href="{{ route('register') }}" class="kc-portal-link">
                    <div>
                        <div class="kc-portal-title">Registrasi Pelanggan</div>
                        <div class="kc-portal-desc">Buat akun pelanggan baru secara otomatis dengan peran customer.</div>
                    </div>
                    <span class="kc-portal-arrow" aria-hidden="true">&rarr;</span>
                </a>

                <a href="{{ route('admin.login') }}" class="kc-portal-link">
                    <div>
                        <div class="kc-portal-title">Portal Login Admin</div>
                        <div class="kc-portal-desc">Akses khusus administrator operasional KirimCepat.</div>
                    </div>
                    <span class="kc-portal-arrow" aria-hidden="true">&rarr;</span>
                </a>
            @endauth
        </aside>
    </section>

    <section class="kc-home-stats" aria-label="Ringkasan layanan">
        <div>
            <div class="kc-stat-number">20K+</div>
            <div class="kc-stat-label">Paket terkirim</div>
        </div>
        <div>
            <div class="kc-stat-number">98%</div>
            <div class="kc-stat-label">Tepat waktu</div>
        </div>
        <div>
            <div class="kc-stat-number">35+</div>
            <div class="kc-stat-label">Kota terjangkau</div>
        </div>
    </section>
</main>

<footer class="kc-dash-footer">
    <span>KirimCepat &middot; Ekspedisi andalan Jawa Timur</span>
    <span>&copy; {{ date('Y') }} KirimCepat</span>
</footer>
</body>
</html>
