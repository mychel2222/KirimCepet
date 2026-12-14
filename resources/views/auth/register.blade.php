@extends('layouts.auth', ['theme' => 'customer'])

@section('title', 'Buat Akun Pelanggan — KirimCepat')

@section('brand-panel')
    <p class="kc-eyebrow">Ekspedisi Andalan Jawa Timur</p>
    <h1 class="kc-hero-title">Langkah kecil untuk kiriman berikutnya.</h1>
    <p class="kc-hero-subtitle">
        Satu akun untuk setiap kebutuhan pengirimanmu. Dari depan pintu sampai ke tangan penerima.
    </p>

    <div class="kc-preview-card" aria-hidden="true">
        <div class="kc-preview-top">
            <div>
                <div class="kc-preview-label">Pengirimanmu, Terpantau</div>
                <div class="kc-preview-route">Surabaya &rarr; Malang</div>
                <div class="kc-preview-meta">KC20261117000128 &middot; Next Day</div>
            </div>
            <span class="kc-status-pill">Diantar</span>
        </div>

        <div class="kc-timeline">
            <div class="kc-timeline-step">
                <span class="kc-timeline-dot"></span>
                <span>Dibuat</span>
            </div>
            <div class="kc-timeline-step">
                <span class="kc-timeline-dot"></span>
                <span>Dijemput</span>
            </div>
            <div class="kc-timeline-step">
                <span class="kc-timeline-dot"></span>
                <span>Transit</span>
            </div>
            <div class="kc-timeline-step">
                <span class="kc-timeline-dot"></span>
                <span>Diantar</span>
            </div>
        </div>

        <div class="kc-preview-note">Estimasi tiba hari ini &middot; Paketmu, prioritas kami.</div>
    </div>

    <div class="kc-stats-row">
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
    </div>
@endsection

@section('top-bar-right')
    <span class="kc-badge-customer">Khusus akun pelanggan</span>
@endsection

@section('form-content')
    <h2 class="kc-form-heading">Buat akun KirimCepat.</h2>
    <p class="kc-form-sub">Daftar sekali, kelola semua kirimanmu.</p>

    <nav class="kc-tabs" aria-label="Pilihan autentikasi">
        <a href="{{ route('login') }}" class="kc-tab">Masuk</a>
        <a href="{{ route('register') }}" class="kc-tab kc-tab--active">Buat akun</a>
    </nav>

    @if ($errors->any())
        <div class="kc-alert kc-alert--danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf

        <div class="kc-field">
            <label for="name" class="kc-label">Nama lengkap</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nama sesuai identitas"
                autocomplete="name"
                required
                autofocus
                class="kc-input {{ $errors->has('name') ? 'kc-input--error' : '' }}"
            >
            @error('name')
                <p class="kc-field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="kc-field">
            <label for="email" class="kc-label">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                autocomplete="email"
                required
                class="kc-input {{ $errors->has('email') ? 'kc-input--error' : '' }}"
            >
            @error('email')
                <p class="kc-field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="kc-field">
            <label for="password" class="kc-label">Kata sandi</label>
            <div class="kc-input-wrap">
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    required
                    class="kc-input kc-input--password {{ $errors->has('password') ? 'kc-input--error' : '' }}"
                >
                <button
                    type="button"
                    class="kc-eye-btn"
                    data-toggle-password="password"
                    aria-label="Tampilkan kata sandi"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="kc-field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="kc-field">
            <label for="password_confirmation" class="kc-label">Konfirmasi kata sandi</label>
            <div class="kc-input-wrap">
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    autocomplete="new-password"
                    required
                    class="kc-input kc-input--password"
                >
                <button
                    type="button"
                    class="kc-eye-btn"
                    data-toggle-password="password_confirmation"
                    aria-label="Tampilkan konfirmasi kata sandi"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <p class="kc-field-hint">Gunakan kombinasi huruf dan angka agar lebih aman.</p>

        <button type="submit" class="kc-btn-primary">
            <span>Buat akun</span>
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>

    <p class="kc-form-switch">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk</a>
    </p>
@endsection

