<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lacak Pengiriman - KirimCepat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-tracking.css') }}">
</head>
<body>
    <header class="tracking-header">
        <a href="{{ route('home') }}" class="tracking-logo">
            <x-brand-logo variant="orange" />
        </a>

        @auth
            <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="tracking-login">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="tracking-login">
                Masuk Akun
            </a>
        @endauth
    </header>

    <main class="tracking-main">
        <section class="tracking-hero">
            <span class="tracking-eyebrow">KIRIMCEPAT TRACKING</span>

            <h1>Lacak Paket Anda</h1>

            <p>
                Masukkan nomor resi untuk mengetahui posisi
                dan perkembangan pengiriman paket Anda.
            </p>

            <form action="{{ route('tracking.search') }}" method="GET"
                  class="tracking-search-form">

                <div class="tracking-input-wrapper">
                    <span>⌕</span>

                    <input
                        type="text"
                        name="tracking_number"
                        placeholder="Masukkan nomor resi"
                        value="{{ old('tracking_number') }}"
                        required
                    >
                </div>

                <button type="submit">
                    Lacak Paket
                </button>
            </form>

            @error('tracking_number')
                <p class="tracking-error">{{ $message }}</p>
            @enderror
        </section>

        <section class="tracking-help">
            <div class="tracking-help-icon">📦</div>

            <h2>Bagaimana cara melacak paket?</h2>

            <p>
                Nomor resi dapat ditemukan pada informasi
                pengiriman yang diberikan setelah transaksi dibuat.
            </p>
        </section>
    </main>

    <footer class="tracking-footer">
        KirimCepat &copy; {{ date('Y') }}
    </footer>
</body>
</html>
