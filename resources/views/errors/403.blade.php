<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditolak — KirimCepat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-auth.css') }}">
</head>
<body class="kc-dash-body">
<main class="kc-dash-main" style="display:flex;align-items:center;justify-content:center;">
    <div class="kc-dash-card" style="max-width:460px;width:100%;text-align:center;">
        <div style="margin-bottom:1.25rem;">
            <x-brand-logo variant="orange" />
        </div>
        <p class="kc-eyebrow">403 &middot; Akses Dibatasi</p>
        <h1 class="kc-dash-title" style="margin-top:0.5rem;">Halaman tidak dapat diakses.</h1>
        <p class="kc-dash-subtitle">
            Akun Anda tidak memiliki izin untuk membuka area ini. Silakan kembali ke dashboard sesuai peran akun Anda.
        </p>

        @auth
            <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="kc-btn-primary">
                Kembali ke dashboard &rarr;
            </a>
        @else
            <a href="{{ route('login') }}" class="kc-btn-primary">
                Masuk ke akun &rarr;
            </a>
        @endauth
    </div>
</main>
</body>
</html>
