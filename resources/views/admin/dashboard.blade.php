@extends('layouts.admin')

@section('title', 'Dashboard Admin — KirimCepat')

@section('content')
    <div class="kc-page-header">
        <div>
            <h1 class="kc-page-title">Pusat Kendali Administrator.</h1>
            <p class="kc-page-sub">
                Selamat datang, {{ auth()->user()->name }}. Kelola daftar pengiriman, pembaruan status paket, dan penugasan kurir dari menu Manajemen Pengiriman.
            </p>
        </div>

        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            <a href="{{ route('admin.shipments.index') }}" class="kc-btn kc-btn--orange">
                <span>Buka Manajemen Pengiriman</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="{{ route('admin.couriers.index') }}" class="kc-btn kc-btn--outline">
                <span>Manajemen Kurir</span>
            </a>
        </div>
    </div>

    <section class="kc-card">
        <h2 class="kc-card-title">Informasi Akun &amp; Ruang Lingkup Aktif</h2>
        <p class="kc-card-sub">
            Statistik operasional, grafik laporan pendapatan, dan CRUD data kurir akan ditambahkan pada tahap PR berikutnya.
        </p>

        <div class="kc-info-two-col" style="margin-top: 1.125rem;">
            <div class="kc-box-panel">
                <div class="kc-box-eyebrow">Akun Administrator</div>
                <div style="font-weight:800;">{{ auth()->user()->name }}</div>
                <div class="kc-muted-sub">{{ auth()->user()->email }}</div>
            </div>

            <div class="kc-box-panel">
                <div class="kc-box-eyebrow">Akses Modul Tersedia</div>
                <div style="font-weight:800;">Manajemen Pengiriman Admin</div>
                <div class="kc-muted-sub">
                    Lihat semua resi, detail paket, pembaruan status berurutan, dan penugasan kurir.
                </div>
            </div>
        </div>
    </section>
@endsection
