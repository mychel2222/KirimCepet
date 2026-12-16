@php
    $selectedService = old('service_type', 'Reguler');
    $shipmentCreated = session('shipment_created');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Pengiriman — KirimCepat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-create-shipment.css') }}">
</head>
<body class="kc-cs-body">
    <header class="kc-cs-header">
        <div class="kc-cs-header-inner">
            <div class="kc-cs-header-left">
                <a href="{{ route('home') }}" aria-label="Beranda KirimCepat">
                    <x-brand-logo variant="orange" />
                </a>
                <span class="kc-cs-role-badge">Area Pelanggan</span>
            </div>

            <div class="kc-cs-header-right">
                <div class="kc-cs-user-meta">
                    <div class="kc-cs-user-name">{{ auth()->user()->name }}</div>
                    <div class="kc-cs-user-email">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="kc-cs-logout-btn">Keluar akun</button>
                </form>
            </div>
        </div>
    </header>

    <main class="kc-cs-main">
        <div class="kc-cs-page-head">
            <div>
                <nav class="kc-cs-breadcrumb" aria-label="Navigasi">
                    <a href="{{ route('customer.dashboard') }}">Dashboard Pelanggan</a>
                    <span aria-hidden="true">/</span>
                    <span>Buat Pengiriman</span>
                </nav>
                <h1 class="kc-cs-title">Buat Pengiriman</h1>
                <p class="kc-cs-subtitle">
                    Lengkapi data pengirim, penerima, detail paket, dan pilih layanan untuk mendapatkan nomor resi otomatis.
                </p>
            </div>
            <a href="{{ route('customer.dashboard') }}" class="kc-cs-btn kc-cs-btn--secondary">
                &larr; Kembali
            </a>
        </div>

        @if ($shipmentCreated)
            <section class="kc-cs-alert kc-cs-alert--success" role="status" aria-live="polite">
                <div class="kc-cs-alert-icon" aria-hidden="true">&#10003;</div>
                <div class="kc-cs-alert-content">
                    <h2 class="kc-cs-alert-title">Pengiriman berhasil dibuat!</h2>
                    <p class="kc-cs-alert-desc">
                        Nomor resi Anda telah diterbitkan dan pengiriman menunggu proses penjemputan.
                    </p>
                    <div class="kc-cs-resi-box">
                        <span class="kc-cs-resi-label">Nomor Resi:</span>
                        <strong class="kc-cs-resi-number">{{ $shipmentCreated['tracking_number'] }}</strong>
                        <span class="kc-cs-resi-meta">
                            Layanan {{ $shipmentCreated['service_type'] }} &middot;
                            {{ number_format((float) $shipmentCreated['chargeable_weight'], 0, ',', '.') }} kg &middot;
                            Rp{{ number_format((float) $shipmentCreated['shipping_cost'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </section>
        @endif

        @if ($errors->any())
            <section class="kc-cs-alert kc-cs-alert--error" role="alert">
                <div class="kc-cs-alert-icon" aria-hidden="true">!</div>
                <div class="kc-cs-alert-content">
                    <h2 class="kc-cs-alert-title">Periksa kembali data pengiriman Anda</h2>
                    <ul class="kc-cs-error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        <form id="kcCreateShipmentPageForm" method="POST" action="{{ route('customer.pengiriman.store') }}" class="kc-cs-layout" novalidate>
            @csrf

            <div class="kc-cs-form-col">
                {{-- DATA PENGIRIM --}}
                <section class="kc-cs-card" aria-labelledby="heading-pengirim">
                    <div class="kc-cs-card-head">
                        <span class="kc-cs-step-num">1</span>
                        <div>
                            <h2 id="heading-pengirim" class="kc-cs-card-title">Data Pengirim</h2>
                            <p class="kc-cs-card-sub">Informasi kontak dan lokasi penjemputan paket.</p>
                        </div>
                    </div>

                    <div class="kc-cs-grid-2">
                        <div class="kc-cs-field">
                            <label for="sender_name" class="kc-cs-label">Nama Pengirim <span class="kc-cs-req">*</span></label>
                            <input
                                type="text"
                                id="sender_name"
                                name="sender_name"
                                value="{{ old('sender_name', auth()->user()->name) }}"
                                maxlength="255"
                                required
                                class="kc-cs-input @error('sender_name') is-invalid @enderror"
                                placeholder="Contoh: Eka Pratama"
                            >
                            @error('sender_name')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="kc-cs-field">
                            <label for="sender_phone" class="kc-cs-label">Nomor Telepon <span class="kc-cs-req">*</span></label>
                            <input
                                type="tel"
                                id="sender_phone"
                                name="sender_phone"
                                value="{{ old('sender_phone') }}"
                                maxlength="20"
                                required
                                class="kc-cs-input @error('sender_phone') is-invalid @enderror"
                                placeholder="Contoh: 081234567890"
                            >
                            @error('sender_phone')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="kc-cs-grid-2 kc-cs-grid-2--city">
                        <div class="kc-cs-field">
                            <label for="sender_city" class="kc-cs-label">Kota Asal <span class="kc-cs-req">*</span></label>
                            <input
                                type="text"
                                id="sender_city"
                                name="sender_city"
                                value="{{ old('sender_city') }}"
                                maxlength="255"
                                required
                                class="kc-cs-input @error('sender_city') is-invalid @enderror"
                                placeholder="Contoh: Surabaya"
                            >
                            @error('sender_city')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="kc-cs-field">
                            <label for="sender_address" class="kc-cs-label">Alamat Lengkap <span class="kc-cs-req">*</span></label>
                            <textarea
                                id="sender_address"
                                name="sender_address"
                                rows="2"
                                maxlength="1000"
                                required
                                class="kc-cs-textarea @error('sender_address') is-invalid @enderror"
                                placeholder="Jalan, nomor rumah, kecamatan, dan kode pos"
                            >{{ old('sender_address') }}</textarea>
                            @error('sender_address')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- DATA PENERIMA --}}
                <section class="kc-cs-card" aria-labelledby="heading-penerima">
                    <div class="kc-cs-card-head">
                        <span class="kc-cs-step-num">2</span>
                        <div>
                            <h2 id="heading-penerima" class="kc-cs-card-title">Data Penerima</h2>
                            <p class="kc-cs-card-sub">Informasi tujuan pengiriman dan kontak penerima.</p>
                        </div>
                    </div>

                    <div class="kc-cs-grid-2">
                        <div class="kc-cs-field">
                            <label for="recipient_name" class="kc-cs-label">Nama Penerima <span class="kc-cs-req">*</span></label>
                            <input
                                type="text"
                                id="recipient_name"
                                name="recipient_name"
                                value="{{ old('recipient_name') }}"
                                maxlength="255"
                                required
                                class="kc-cs-input @error('recipient_name') is-invalid @enderror"
                                placeholder="Contoh: Nadia Putri"
                            >
                            @error('recipient_name')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="kc-cs-field">
                            <label for="recipient_phone" class="kc-cs-label">Nomor Telepon <span class="kc-cs-req">*</span></label>
                            <input
                                type="tel"
                                id="recipient_phone"
                                name="recipient_phone"
                                value="{{ old('recipient_phone') }}"
                                maxlength="20"
                                required
                                class="kc-cs-input @error('recipient_phone') is-invalid @enderror"
                                placeholder="Contoh: 085723456789"
                            >
                            @error('recipient_phone')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="kc-cs-grid-2 kc-cs-grid-2--city">
                        <div class="kc-cs-field">
                            <label for="recipient_city" class="kc-cs-label">Kota Tujuan <span class="kc-cs-req">*</span></label>
                            <input
                                type="text"
                                id="recipient_city"
                                name="recipient_city"
                                value="{{ old('recipient_city') }}"
                                maxlength="255"
                                required
                                class="kc-cs-input @error('recipient_city') is-invalid @enderror"
                                placeholder="Contoh: Malang"
                            >
                            @error('recipient_city')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="kc-cs-field">
                            <label for="recipient_address" class="kc-cs-label">Alamat Lengkap <span class="kc-cs-req">*</span></label>
                            <textarea
                                id="recipient_address"
                                name="recipient_address"
                                rows="2"
                                maxlength="1000"
                                required
                                class="kc-cs-textarea @error('recipient_address') is-invalid @enderror"
                                placeholder="Jalan, nomor rumah, kecamatan, dan patokan lokasi"
                            >{{ old('recipient_address') }}</textarea>
                            @error('recipient_address')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- DETAIL PAKET --}}
                <section class="kc-cs-card" aria-labelledby="heading-paket">
                    <div class="kc-cs-card-head">
                        <span class="kc-cs-step-num">3</span>
                        <div>
                            <h2 id="heading-paket" class="kc-cs-card-title">Detail Paket</h2>
                            <p class="kc-cs-card-sub">Masukkan berat aktual dan dimensi paket untuk menghitung berat volumetrik.</p>
                        </div>
                    </div>

                    <div class="kc-cs-grid-4">
                        <div class="kc-cs-field">
                            <label for="actual_weight" class="kc-cs-label">Berat Aktual (kg) <span class="kc-cs-req">*</span></label>
                            <input
                                type="number"
                                id="actual_weight"
                                name="actual_weight"
                                value="{{ old('actual_weight') }}"
                                step="0.01"
                                min="0.01"
                                required
                                class="kc-cs-input js-calc-input @error('actual_weight') is-invalid @enderror"
                                placeholder="1.5"
                            >
                            @error('actual_weight')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="kc-cs-field">
                            <label for="length" class="kc-cs-label">Panjang (cm) <span class="kc-cs-req">*</span></label>
                            <input
                                type="number"
                                id="length"
                                name="length"
                                value="{{ old('length') }}"
                                step="0.01"
                                min="0.01"
                                required
                                class="kc-cs-input js-calc-input @error('length') is-invalid @enderror"
                                placeholder="30"
                            >
                            @error('length')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="kc-cs-field">
                            <label for="width" class="kc-cs-label">Lebar (cm) <span class="kc-cs-req">*</span></label>
                            <input
                                type="number"
                                id="width"
                                name="width"
                                value="{{ old('width') }}"
                                step="0.01"
                                min="0.01"
                                required
                                class="kc-cs-input js-calc-input @error('width') is-invalid @enderror"
                                placeholder="20"
                            >
                            @error('width')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="kc-cs-field">
                            <label for="height" class="kc-cs-label">Tinggi (cm) <span class="kc-cs-req">*</span></label>
                            <input
                                type="number"
                                id="height"
                                name="height"
                                value="{{ old('height') }}"
                                step="0.01"
                                min="0.01"
                                required
                                class="kc-cs-input js-calc-input @error('height') is-invalid @enderror"
                                placeholder="15"
                            >
                            @error('height')
                                <p class="kc-cs-field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- PILIHAN LAYANAN --}}
                <section class="kc-cs-card" aria-labelledby="heading-layanan">
                    <div class="kc-cs-card-head">
                        <span class="kc-cs-step-num">4</span>
                        <div>
                            <h2 id="heading-layanan" class="kc-cs-card-title">Pilihan Layanan</h2>
                            <p class="kc-cs-card-sub">Pilih jenis layanan pengiriman sesuai kebutuhan Anda.</p>
                        </div>
                    </div>

                    <div class="kc-cs-service-grid" role="radiogroup" aria-label="Pilihan Layanan">
                        @foreach ($services as $serviceKey => $service)
                            <label class="kc-cs-service-card">
                                <input
                                    type="radio"
                                    name="service_type"
                                    value="{{ $serviceKey }}"
                                    data-rate="{{ $service['rate'] }}"
                                    class="kc-cs-service-radio js-calc-service"
                                    @checked($selectedService === $serviceKey)
                                >
                                <span class="kc-cs-service-body">
                                    <span class="kc-cs-service-top">
                                        <strong class="kc-cs-service-name">{{ $service['label'] }}</strong>
                                        <span class="kc-cs-service-rate">Rp{{ number_format($service['rate'], 0, ',', '.') }}/kg</span>
                                    </span>
                                    <span class="kc-cs-service-desc">{{ $service['description'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('service_type')
                        <p class="kc-cs-field-error">{{ $message }}</p>
                    @enderror
                </section>
            </div>

            {{-- RINGKASAN BERAT & ESTIMASI ONGKIR --}}
            <aside class="kc-cs-summary-col" aria-label="Ringkasan berat dan estimasi ongkir">
                <div class="kc-cs-summary-card">
                    <h2 class="kc-cs-summary-title">Ringkasan Pengiriman</h2>
                    <p class="kc-cs-summary-sub">Estimasi dihitung otomatis dari berat aktual dan volumetrik.</p>

                    <dl class="kc-cs-summary-list">
                        <div class="kc-cs-summary-row">
                            <dt>Berat Aktual</dt>
                            <dd id="summaryActualWeight">0,00 kg</dd>
                        </div>
                        <div class="kc-cs-summary-row">
                            <dt>Berat Volumetrik</dt>
                            <dd id="summaryVolumetricWeight">0,00 kg</dd>
                        </div>
                        <div class="kc-cs-summary-row kc-cs-summary-row--highlight">
                            <dt>Berat Ditagihkan (pembulatan ke atas)</dt>
                            <dd id="summaryChargeableWeight">0 kg</dd>
                        </div>
                        <div class="kc-cs-summary-row">
                            <dt>Layanan Dipilih</dt>
                            <dd id="summaryServiceName">{{ $selectedService }}</dd>
                        </div>
                        <div class="kc-cs-summary-row">
                            <dt>Tarif Layanan</dt>
                            <dd id="summaryServiceRate">Rp8.000/kg</dd>
                        </div>
                    </dl>

                    <div class="kc-cs-total-box">
                        <span class="kc-cs-total-label">Estimasi Ongkir</span>
                        <strong class="kc-cs-total-value" id="summaryShippingCost">Rp0</strong>
                    </div>

                    <p class="kc-cs-formula-note">
                        Rumus: (P &times; L &times; T) &divide; 6000. Ongkir final dihitung ulang secara otomatis oleh sistem saat pengiriman disimpan.
                    </p>

                    <div class="kc-cs-actions">
                        <button type="submit" class="kc-cs-btn kc-cs-btn--primary">
                            Buat Pengiriman
                        </button>
                        <a href="{{ route('customer.dashboard') }}" class="kc-cs-btn kc-cs-btn--ghost">
                            Kembali
                        </a>
                    </div>
                </div>
            </aside>
        </form>
    </main>

    <footer class="kc-cs-footer">
        <span>KirimCepat &middot; Layanan Pengiriman Terpercaya</span>
        <span>&copy; {{ date('Y') }} KirimCepat</span>
    </footer>

    <script src="{{ asset('js/kirimcepat-create-shipment.js') }}" defer></script>
</body>
</html>
