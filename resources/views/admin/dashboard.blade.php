@extends('layouts.dashboard', ['roleBadge' => 'admin'])

@section('title', 'Dashboard Admin — KirimCepat')

@section('role-label', 'Area Admin')

@section('content')
    <section class="kc-dash-card">
        <p class="kc-eyebrow">Workspace / Admin</p>
        <h1 class="kc-dash-title">Pusat Kendali Administrator.</h1>
        <p class="kc-dash-subtitle">
            Selamat datang, {{ auth()->user()->name }}. Halaman ini merupakan dashboard sementara untuk verifikasi autentikasi dan kontrol akses peran administrator.
        </p>

        <div class="kc-info-grid">
            <div class="kc-info-box">
                <div class="kc-info-box-label">Nama Administrator</div>
                <div class="kc-info-box-value">{{ auth()->user()->name }}</div>
            </div>
            <div class="kc-info-box">
                <div class="kc-info-box-label">Email</div>
                <div class="kc-info-box-value">{{ auth()->user()->email }}</div>
            </div>
            <div class="kc-info-box">
                <div class="kc-info-box-label">Peran</div>
                <div class="kc-info-box-value">Administrator</div>
            </div>
        </div>

        <div class="kc-dash-note">
            Fitur manajemen pengiriman, pengelolaan status paket, penugasan kurir, manajemen kurir, dan laporan operasional akan ditambahkan pada tahap pengembangan berikutnya.
        </div>
    </section>
@endsection
