@php
    $ctaDestination = auth()->check()
        ? route(auth()->user()->dashboardRoute())
        : route('register');

    $eastJavaCities = [
        'Surabaya',
        'Malang',
        'Sidoarjo',
        'Gresik',
        'Mojokerto',
        'Pasuruan',
        'Probolinggo',
        'Batu',
        'Kediri',
        'Blitar',
        'Tulungagung',
        'Madiun',
        'Jember',
        'Banyuwangi',
        'Lumajang',
        'Bondowoso',
        'Situbondo',
        'Jombang',
        'Nganjuk',
        'Tuban',
        'Lamongan',
        'Bojonegoro',
        'Ponorogo',
        'Ngawi',
        'Magetan',
        'Pacitan',
        'Trenggalek',
        'Bangkalan',
        'Sampang',
        'Pamekasan',
        'Sumenep',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KirimCepat — Ekspedisi Andalan Jawa Timur</title>
    <meta name="description" content="Solusi pengiriman terpercaya ke seluruh Jawa Timur. Jemput di depan pintu, lacak secara real-time, sampai tujuan tepat waktu.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-landing.css') }}">
</head>
<body>

<div class="kc-top-band" id="beranda">
    {{-- SECTION 01 — NAVIGATION BAR --}}
    <div class="kc-navbar-wrap">
        <div class="kc-container">
            <header class="kc-navbar">
                <a href="{{ route('home') }}" aria-label="Beranda KirimCepat">
                    <x-brand-logo variant="orange" />
                </a>

                <nav aria-label="Navigasi utama">
                    <ul class="kc-nav-links">
                        <li><a href="#beranda" class="kc-nav-link">Beranda</a></li>
                        <li><a href="#layanan" class="kc-nav-link">Layanan</a></li>
                        <li><a href="#cara-kerja" class="kc-nav-link">Cara Kerja</a></li>
                        <li><a href="#untuk-bisnis" class="kc-nav-link">Untuk Bisnis</a></li>
                        <li><a href="#bantuan" class="kc-nav-link">Bantuan</a></li>
                    </ul>
                </nav>

                <div class="kc-nav-actions">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="kc-nav-login" style="background:none;border:none;cursor:pointer;">
                                Keluar
                            </button>
                        </form>
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="kc-btn kc-btn-primary">
                            <span>Dashboard</span>
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="kc-nav-login">Masuk</a>
                        <a href="{{ route('register') }}" class="kc-btn kc-btn-primary">
                            <span>Buat akun</span>
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    @endauth
                </div>

                <button
                    type="button"
                    class="kc-nav-toggle"
                    id="kcNavToggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="kcMobileMenu"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="7" x2="20" y2="7"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="17" x2="20" y2="17"/>
                    </svg>
                </button>
            </header>

            <div class="kc-mobile-menu" id="kcMobileMenu">
                <div class="kc-mobile-links">
                    <a href="#beranda">Beranda</a>
                    <a href="#layanan">Layanan</a>
                    <a href="#cara-kerja">Cara Kerja</a>
                    <a href="#untuk-bisnis">Untuk Bisnis</a>
                    <a href="#bantuan">Bantuan</a>
                </div>
                <div class="kc-mobile-actions">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="kc-btn kc-btn-primary">
                            <span>Buka Dashboard</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="kc-btn kc-btn-secondary">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="kc-btn kc-btn-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="kc-btn kc-btn-primary">
                            <span>Buat akun</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 02 — HERO SECTION --}}
    <section class="kc-hero">
        <div class="kc-container">
            <div class="kc-hero-grid">
                <div>
                    <span class="kc-hero-badge">Ekspedisi andalan Jawa Timur</span>
                    <h1 class="kc-hero-heading">
                        Kirim paket jadi<br>
                        lebih cepat &amp; <span>tenang.</span>
                    </h1>
                    <p class="kc-hero-subtext">
                        Solusi pengiriman terpercaya ke seluruh Jawa Timur. Jemput di depan pintu, lacak secara real-time, sampai tujuan tepat waktu.
                    </p>

                    <div class="kc-hero-ctas">
                        <a href="{{ $ctaDestination }}" class="kc-btn kc-btn-primary kc-btn-primary--lg">
                            <span>Kirim Sekarang</span>
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <button type="button" class="kc-btn kc-btn-secondary" data-open-tab="lacak-resi">
                            <span>Lacak Paket</span>
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Shipment Checking Card --}}
                <div class="kc-checker-card" id="cek-pengiriman">
                    <div class="kc-tab-list" role="tablist" aria-label="Cek Ongkir dan Lacak Resi">
                        <button
                            type="button"
                            class="kc-tab-btn is-active"
                            role="tab"
                            id="tab-cek-ongkir"
                            aria-selected="true"
                            aria-controls="panel-cek-ongkir"
                            data-tab-target="cek-ongkir"
                        >
                            Cek Ongkir
                        </button>
                        <button
                            type="button"
                            class="kc-tab-btn"
                            role="tab"
                            id="tab-lacak-resi"
                            aria-selected="false"
                            aria-controls="panel-lacak-resi"
                            data-tab-target="lacak-resi"
                        >
                            Lacak Resi
                        </button>
                    </div>

                    {{-- Tab 1: Cek Ongkir --}}
                    <div class="kc-tab-panel is-active" id="panel-cek-ongkir" role="tabpanel" aria-labelledby="tab-cek-ongkir">
                        <h2 class="kc-checker-title">Pengirimanmu mulai di sini.</h2>

                        <form id="kcOngkirForm" novalidate>
                            <div class="kc-field">
                                <label for="kcOriginCity" class="kc-field-label">Kota asal</label>
                                <div class="kc-select-wrap">
                                    <select id="kcOriginCity" name="origin_city" class="kc-select">
                                        @foreach ($eastJavaCities as $city)
                                            <option value="{{ $city }}" @selected($city === 'Surabaya')>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="kc-select-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="kc-field">
                                <label for="kcDestinationCity" class="kc-field-label">Kota tujuan</label>
                                <div class="kc-select-wrap">
                                    <select id="kcDestinationCity" name="destination_city" class="kc-select">
                                        @foreach ($eastJavaCities as $city)
                                            <option value="{{ $city }}" @selected($city === 'Malang')>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="kc-select-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="kc-weight-action-row">
                                <div class="kc-field">
                                    <label for="kcWeight" class="kc-field-label">Berat paket</label>
                                    <div class="kc-input-unit-wrap">
                                        <input
                                            type="number"
                                            id="kcWeight"
                                            name="weight"
                                            class="kc-input"
                                            value="1"
                                            min="0.1"
                                            max="500"
                                            step="0.5"
                                            required
                                        >
                                        <span class="kc-input-unit">kg</span>
                                    </div>
                                </div>

                                <button type="submit" class="kc-btn kc-btn-primary kc-checker-submit">
                                    <span>Cek Tarif</span>
                                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </form>

                        <p class="kc-checker-note">Layanan pengiriman ke seluruh Jawa Timur.</p>

                        <div class="kc-result-box" id="kcOngkirResult" aria-live="polite"></div>
                    </div>

                    {{-- Tab 2: Lacak Resi --}}
                    <div class="kc-tab-panel" id="panel-lacak-resi" role="tabpanel" aria-labelledby="tab-lacak-resi">
                        <h2 class="kc-checker-title">Lacak perjalanan paketmu.</h2>

                        <form id="kcResiForm" data-track-url="{{ route('tracking.lookup') }}" novalidate>
                            <div class="kc-field">
                                <label for="kcTrackingNumber" class="kc-field-label">Nomor resi</label>
                                <input
                                    type="text"
                                    id="kcTrackingNumber"
                                    name="tracking_number"
                                    class="kc-input"
                                    placeholder="Masukkan nomor resi (mis. KC240520123456)"
                                    autocomplete="off"
                                    required
                                >
                            </div>

                            <button type="submit" class="kc-btn kc-btn-primary kc-checker-submit">
                                <span>Lacak Paket</span>
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </form>

                        <p class="kc-checker-note">Pantau status paket secara real-time di seluruh Jawa Timur.</p>

                        <div class="kc-result-box" id="kcResiResult" aria-live="polite"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 03 — STATISTICS --}}
    <section class="kc-stats-section" aria-label="Statistik pengiriman KirimCepat">
        <div class="kc-container">
            <div class="kc-stats-bar">
                <div class="kc-stat-item">
                    <span class="kc-stat-value">20K+</span>
                    <span class="kc-stat-label">Paket terkirim</span>
                </div>
                <div class="kc-stat-item">
                    <span class="kc-stat-value">98%</span>
                    <span class="kc-stat-label">Tepat waktu</span>
                </div>
                <div class="kc-stat-item">
                    <span class="kc-stat-value">35+</span>
                    <span class="kc-stat-label">Kota terjangkau</span>
                </div>
            </div>
        </div>
    </section>
</div>

<main>
    {{-- SECTION 04 — SHIPPING SERVICES --}}
    <section class="kc-section kc-section--white" id="layanan">
        <div class="kc-container">
            <div class="kc-services-header">
                <div>
                    <span class="kc-eyebrow">LAYANAN KAMI</span>
                    <h2 class="kc-section-heading">
                        Pengiriman mudah,<br>
                        untuk setiap kebutuhan.
                    </h2>
                </div>
                <p class="kc-section-desc">
                    Dari paket pribadi sampai kebutuhan bisnis, kami memastikan setiap kiriman tiba dengan aman dan tepat waktu.
                </p>
            </div>

            <div class="kc-services-grid">
                {{-- CARD 1 — SAME DAY --}}
                <article class="kc-service-card kc-service-card--featured">
                    <div class="kc-service-top">
                        <h3 class="kc-service-name">Same Day</h3>
                        <span class="kc-popular-badge">PALING POPULER</span>
                    </div>
                    <p class="kc-service-desc">
                        Paket tiba di hari yang sama untuk pengiriman dalam kota.
                    </p>
                    <p class="kc-service-eta">6&ndash;8 jam</p>
                    <div class="kc-service-price-block">
                        <span class="kc-service-price-label">Mulai dari</span>
                        <div class="kc-service-price">Rp12.000</div>
                    </div>
                    <a href="#cek-pengiriman" class="kc-service-link" data-select-service="Same Day">
                        <span>Pilih layanan</span>
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </article>

                {{-- CARD 2 — NEXT DAY --}}
                <article class="kc-service-card">
                    <div class="kc-service-top">
                        <h3 class="kc-service-name">Next Day</h3>
                    </div>
                    <p class="kc-service-desc">
                        Solusi ekonomis dengan estimasi tiba keesokan harinya.
                    </p>
                    <p class="kc-service-eta">1&ndash;2 hari</p>
                    <div class="kc-service-price-block">
                        <span class="kc-service-price-label">Mulai dari</span>
                        <div class="kc-service-price">Rp8.000</div>
                    </div>
                    <a href="#cek-pengiriman" class="kc-service-link" data-select-service="Next Day">
                        <span>Pilih layanan</span>
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </article>

                {{-- CARD 3 — KARGO --}}
                <article class="kc-service-card">
                    <div class="kc-service-top">
                        <h3 class="kc-service-name">Kargo</h3>
                    </div>
                    <p class="kc-service-desc">
                        Pengiriman barang besar dan berat dengan harga lebih hemat.
                    </p>
                    <p class="kc-service-eta">2&ndash;4 hari</p>
                    <div class="kc-service-price-block">
                        <span class="kc-service-price-label">Mulai dari</span>
                        <div class="kc-service-price">Rp4.500/kg</div>
                    </div>
                    <a href="#cek-pengiriman" class="kc-service-link" data-select-service="Kargo">
                        <span>Pilih layanan</span>
                        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M4.5 11.5L11.5 4.5M11.5 4.5H5.5M11.5 4.5V10.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </article>
            </div>
        </div>
    </section>

    {{-- SECTION 05 — HOW IT WORKS --}}
    <section class="kc-section kc-section--gray" id="cara-kerja">
        <div class="kc-container">
            <div class="kc-steps-grid">
                <div class="kc-steps-left">
                    <span class="kc-eyebrow">CARA KERJA</span>
                    <h2 class="kc-section-heading">
                        Kirim paket<br>
                        tanpa ribet.
                    </h2>
                    <p class="kc-section-desc">
                        Hanya empat langkah sederhana, selanjutnya biar kami yang urus.
                    </p>
                    <a href="{{ $ctaDestination }}" class="kc-text-cta">
                        <span>Kirim Sekarang</span>
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>

                <div class="kc-step-list">
                    <div class="kc-step-item">
                        <span class="kc-step-num">01</span>
                        <div>
                            <h3 class="kc-step-title">Isi data pengiriman</h3>
                            <p class="kc-step-desc">Masukkan detail pengirim, penerima, dan paket.</p>
                        </div>
                    </div>
                    <div class="kc-step-item">
                        <span class="kc-step-num">02</span>
                        <div>
                            <h3 class="kc-step-title">Pilih layanan</h3>
                            <p class="kc-step-desc">Sesuaikan kecepatan dan biaya dengan kebutuhanmu.</p>
                        </div>
                    </div>
                    <div class="kc-step-item">
                        <span class="kc-step-num">03</span>
                        <div>
                            <h3 class="kc-step-title">Kurir menjemput</h3>
                            <p class="kc-step-desc">Kurir kami datang mengambil paket di lokasimu.</p>
                        </div>
                    </div>
                    <div class="kc-step-item">
                        <span class="kc-step-num">04</span>
                        <div>
                            <h3 class="kc-step-title">Paket sampai</h3>
                            <p class="kc-step-desc">Pantau perjalanan paket hingga tiba dengan aman.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 06 — BUSINESS SERVICES --}}
    <section class="kc-section kc-section--white" id="untuk-bisnis">
        <div class="kc-container">
            <div class="kc-business-grid">
                <div class="kc-business-left">
                    <span class="kc-eyebrow">KIRIMCEPAT BUSINESS</span>
                    <h2 class="kc-section-heading">
                        Partner logistik yang<br>
                        tumbuh bersama bisnismu.
                    </h2>
                    <p class="kc-section-desc">
                        Kelola ratusan pengiriman dalam satu dashboard. Lebih efisien, transparan, dan mudah dipantau.
                    </p>

                    <ul class="kc-benefit-list">
                        <li class="kc-benefit-item">
                            <svg class="kc-benefit-icon" width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8.5L6.5 11.5L12.5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Dashboard pengiriman terpusat</span>
                        </li>
                        <li class="kc-benefit-item">
                            <svg class="kc-benefit-icon" width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8.5L6.5 11.5L12.5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Rekap &amp; laporan otomatis</span>
                        </li>
                        <li class="kc-benefit-item">
                            <svg class="kc-benefit-icon" width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8.5L6.5 11.5L12.5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Dukungan prioritas</span>
                        </li>
                    </ul>

                    <a href="{{ $ctaDestination }}" class="kc-btn kc-btn-secondary">
                        <span>Pelajari untuk Bisnis</span>
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>

                {{-- Dashboard Preview UI Card --}}
                <div class="kc-dashboard-preview" aria-label="Ilustrasi dashboard KirimCepat Business">
                    <div>
                        <p class="kc-preview-subtitle">Ringkasan hari ini</p>
                        <h3 class="kc-preview-greeting">Halo, Bisnis Maju</h3>
                    </div>

                    <div class="kc-preview-metrics">
                        <div class="kc-preview-metric-card">
                            <div class="kc-preview-metric-label">Total Kiriman</div>
                            <div class="kc-preview-metric-value">1.248</div>
                        </div>
                        <div class="kc-preview-metric-card">
                            <div class="kc-preview-metric-label">Dalam Proses</div>
                            <div class="kc-preview-metric-value">186</div>
                        </div>
                        <div class="kc-preview-metric-card">
                            <div class="kc-preview-metric-label">Terkirim</div>
                            <div class="kc-preview-metric-value">1.062</div>
                        </div>
                    </div>

                    <div class="kc-preview-recent">
                        <h4 class="kc-preview-recent-title">Pengiriman terbaru</h4>
                        <div class="kc-shipment-list">
                            <div class="kc-shipment-row">
                                <span class="kc-shipment-code">KC240520123456</span>
                                <span class="kc-status-badge kc-status-badge--process">Diproses</span>
                            </div>
                            <div class="kc-shipment-row">
                                <span class="kc-shipment-code">KC240520118902</span>
                                <span class="kc-status-badge kc-status-badge--process">Diproses</span>
                            </div>
                            <div class="kc-shipment-row">
                                <span class="kc-shipment-code">KC240519994201</span>
                                <span class="kc-status-badge kc-status-badge--done">Terkirim</span>
                            </div>
                        </div>
                    </div>

                    <p class="kc-preview-caption">Ilustrasi dashboard KirimCepat Business</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 07 — WHY KIRIMCEPAT? --}}
    <section class="kc-why-section" id="bantuan">
        <div class="kc-container">
            <div class="kc-why-inner">
                <span class="kc-eyebrow">KENAPA KIRIMCEPAT?</span>
                <h2 class="kc-section-heading">Setiap paket, kami jaga sepenuh hati.</h2>

                <div class="kc-features-grid">
                    <div>
                        <svg class="kc-feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3L5 6V11.5C5 16.05 7.98 20.18 12 21.5C16.02 20.18 19 16.05 19 11.5V6L12 3Z"/>
                            <path d="M9.2 12.2L11.1 14.1L15 10.2"/>
                        </svg>
                        <h3 class="kc-feature-title">Aman &amp; terlindungi</h3>
                        <p class="kc-feature-desc">
                            Setiap paket ditangani dengan standar keamanan terbaik.
                        </p>
                    </div>

                    <div>
                        <svg class="kc-feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5"/>
                            <path d="M12 7.5V12L15 13.8"/>
                            <path d="M12 2V3.5M12 20.5V22M2 12H3.5M20.5 12H22"/>
                        </svg>
                        <h3 class="kc-feature-title">Pelacakan real-time</h3>
                        <p class="kc-feature-desc">
                            Pantau perjalanan paket kapan saja dengan status yang jelas.
                        </p>
                    </div>

                    <div>
                        <svg class="kc-feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 13V12C4 7.58 7.58 4 12 4C16.42 4 20 7.58 20 12V13"/>
                            <rect x="3" y="12.5" width="3.5" height="6" rx="1.5"/>
                            <rect x="17.5" y="12.5" width="3.5" height="6" rx="1.5"/>
                            <path d="M20 18.5C20 20.16 18.66 21 17 21H13.5"/>
                        </svg>
                        <h3 class="kc-feature-title">Bantuan responsif</h3>
                        <p class="kc-feature-desc">
                            Tim kami siap membantu saat kamu membutuhkannya.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 08 — CTA BANNER --}}
    <section class="kc-cta-banner" aria-label="Mulai kirim paket">
        <div class="kc-container">
            <div class="kc-cta-banner-inner">
                <div>
                    <span class="kc-cta-eyebrow">Siap mengirim hari ini?</span>
                    <h2 class="kc-cta-heading">Paketmu, prioritas kami.</h2>
                    <p class="kc-cta-sub">Mulai pengiriman pertamamu bersama KirimCepat.</p>
                </div>

                <a href="{{ $ctaDestination }}" class="kc-btn kc-btn-primary kc-btn-primary--lg">
                    <span>Kirim Paket Sekarang</span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
</main>

{{-- SECTION 09 — FOOTER --}}
<footer class="kc-footer">
    <div class="kc-container">
        <div class="kc-footer-grid">
            <div>
                <a href="{{ route('home') }}" aria-label="Beranda KirimCepat">
                    <x-brand-logo variant="orange" />
                </a>
                <p class="kc-footer-tagline">
                    Menghubungkan paketmu ke seluruh Jawa Timur, lebih cepat dan lebih mudah.
                </p>
            </div>

            <div>
                <h3 class="kc-footer-col-title">Perusahaan</h3>
                <ul class="kc-footer-links">
                    <li><a href="#bantuan">Tentang Kami</a></li>
                    <li><a href="#untuk-bisnis">Untuk Bisnis</a></li>
                    <li><a href="#cara-kerja">Cara Kerja</a></li>
                </ul>
            </div>

            <div>
                <h3 class="kc-footer-col-title">Layanan</h3>
                <ul class="kc-footer-links">
                    <li><a href="#layanan">Same Day</a></li>
                    <li><a href="#layanan">Next Day</a></li>
                    <li><a href="#layanan">Kargo</a></li>
                </ul>
            </div>

            <div>
                <h3 class="kc-footer-col-title">Bantuan</h3>
                <ul class="kc-footer-links">
                    <li><a href="#cek-pengiriman" data-open-tab="cek-ongkir">Cek Ongkir</a></li>
                    <li><a href="#cek-pengiriman" data-open-tab="lacak-resi">Lacak Paket</a></li>
                    <li><a href="#bantuan">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>

        <div class="kc-footer-bottom">
            &copy; 2025 KirimCepat. Semua hak dilindungi.
        </div>
    </div>
</footer>

<script src="{{ asset('js/kirimcepat-landing.js') }}" defer></script>
</body>
</html>
