<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KirimCepat')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-auth.css') }}">
</head>
<body>
@php
    $theme = $theme ?? 'customer';
    $isAdminTheme = $theme === 'admin';
@endphp

<div class="kc-auth-shell">
    <aside class="kc-brand-panel {{ $isAdminTheme ? 'kc-brand-panel--admin' : 'kc-brand-panel--customer' }}">
        <div>
            <a href="{{ route('home') }}" aria-label="Beranda KirimCepat">
                <x-brand-logo :variant="$isAdminTheme ? 'white' : 'orange'" />
            </a>
        </div>

        <div class="kc-brand-content">
            @yield('brand-panel')
        </div>

        <footer class="kc-brand-footer">
            &copy; {{ date('Y') }} KirimCepat &middot; Jawa Timur
        </footer>
    </aside>

    <main class="kc-form-panel">
        <div class="kc-top-bar">
            <a href="{{ route('home') }}" class="kc-link-muted">&larr; Kembali ke beranda</a>
            @yield('top-bar-right')
        </div>

        <div class="kc-form-wrapper">
            @yield('form-content')
        </div>

        <div></div>
    </main>
</div>

<script>
document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
    button.addEventListener('click', function () {
        var targetId = button.getAttribute('data-toggle-password');
        var input = document.getElementById(targetId);
        if (!input) {
            return;
        }
        var isHidden = input.getAttribute('type') === 'password';
        input.setAttribute('type', isHidden ? 'text' : 'password');
        button.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
});
</script>
</body>
</html>

