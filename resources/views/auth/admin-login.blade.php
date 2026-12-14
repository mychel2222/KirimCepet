@extends('layouts.auth', ['theme' => 'admin'])

@section('title', 'Masuk Administrator — KirimCepat')

@section('brand-panel')
    <p class="kc-eyebrow">KirimCepat &middot; Area Admin</p>
    <h1 class="kc-hero-title">Kendali penuh untuk setiap pengiriman.</h1>
    <p class="kc-hero-subtitle">
        Pantau operasional, kelola status, dan hubungkan setiap paket dengan kurir yang tepat.
    </p>

    <div class="kc-preview-card" aria-hidden="true">
        <div class="kc-preview-label">Pusat Kendali Operasional</div>
        <div class="kc-preview-route">Setiap paket, terus bergerak.</div>

        <div class="kc-admin-metrics">
            <div>
                <div class="kc-metric-value">248</div>
                <div class="kc-metric-label">Pengiriman hari ini</div>
            </div>
            <div>
                <div class="kc-metric-value">170</div>
                <div class="kc-metric-label">Paket aktif</div>
            </div>
            <div>
                <div class="kc-metric-value">78</div>
                <div class="kc-metric-label">Diterima</div>
            </div>
        </div>

        <div class="kc-admin-banner">Jawa Timur &middot; Operasional terpusat dalam satu dashboard</div>
    </div>

    <div>
        <div class="kc-admin-guard-title">Akses terbatas. Tanggung jawab tanpa batas.</div>
        <p class="kc-admin-guard-sub">Hanya untuk administrator KirimCepat yang terdaftar.</p>
    </div>
@endsection

@section('top-bar-right')
    <a href="{{ route('login') }}" class="kc-link-orange">Masuk sebagai pelanggan &rarr;</a>
@endsection

@section('form-content')
    <p class="kc-eyebrow">Akses Administrator</p>
    <h2 class="kc-form-heading">Masuk ke pusat kendali.</h2>
    <p class="kc-form-sub">Gunakan akun admin yang sudah terdaftar.</p>

    @if ($errors->any())
        <div class="kc-alert kc-alert--danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.attempt') }}" novalidate>
        @csrf

        <div class="kc-field">
            <label for="email" class="kc-label">Email admin</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="admin@kirimcepat.id"
                autocomplete="email"
                required
                autofocus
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
                    placeholder="Masukkan kata sandi admin"
                    autocomplete="current-password"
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

        <div class="kc-remember-row">
            <label class="kc-checkbox-label">
                <input type="checkbox" name="remember" value="1" class="kc-checkbox" {{ old('remember') ? 'checked' : '' }}>
                <span>Ingat perangkat ini</span>
            </label>
        </div>

        <button type="submit" class="kc-btn-primary">
            <span>Masuk ke dashboard admin</span>
            <span aria-hidden="true">&rarr;</span>
        </button>
    </form>

    <p class="kc-form-footnote">Akses dan sesi disesuaikan dengan peran administrator.</p>
@endsection
