@extends('layouts.dashboard', ['roleBadge' => 'customer'])

@section('title', 'Dashboard Pelanggan — KirimCepat')

@section('role-label', 'Area Pelanggan')

@section('content')
    <section class="kc-dash-card">
        <p class="kc-eyebrow">Workspace / Pelanggan</p>
        <h1 class="kc-dash-title">Halo, {{ auth()->user()->name }}.</h1>
        <p class="kc-dash-subtitle">
            Anda berhasil masuk ke akun pelanggan KirimCepat. Halaman ini merupakan dashboard sementara untuk verifikasi autentikasi dan kontrol akses peran pelanggan.
        </p>

        <div class="kc-info-grid">
            <div class="kc-info-box">
                <div class="kc-info-box-label">Nama Akun</div>
                <div class="kc-info-box-value">{{ auth()->user()->name }}</div>
            </div>
            <div class="kc-info-box">
                <div class="kc-info-box-label">Email</div>
                <div class="kc-info-box-value">{{ auth()->user()->email }}</div>
            </div>
            <div class="kc-info-box">
                <div class="kc-info-box-label">Peran</div>
                <div class="kc-info-box-value">Customer</div>
            </div>
        </div>

        <div class="kc-dash-note">
            Fitur pembuatan pengiriman, riwayat pengiriman, dan pelacakan paket akan ditambahkan pada tahap pengembangan berikutnya.
        </div>
    </section>
@endsection
