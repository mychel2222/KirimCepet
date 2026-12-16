@php
    use App\Models\Shipment;

    $statusLabels = [
        Shipment::STATUS_DIBUAT => 'Dibuat',
        Shipment::STATUS_DIJEMPUT => 'Dijemput',
        Shipment::STATUS_TRANSIT => 'Transit',
        Shipment::STATUS_DIANTAR => 'Diantar',
        Shipment::STATUS_DITERIMA => 'Diterima',
    ];

    $trackedRank = $trackedShipment
        ? (Shipment::STATUS_SEQUENCE[$trackedShipment->status] ?? 1)
        : 0;

    $trackedLogByStatus = [];
    if ($trackedShipment) {
        foreach ($trackedShipment->logs as $log) {
            $trackedLogByStatus[$log->status] = $log;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pelanggan — KirimCepat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-customer.css') }}">
</head>
<body>
<div class="kc-cust-shell">
    {{-- LEFT SIDEBAR --}}
    <aside class="kc-sidebar" id="kcCustomerSidebar" aria-label="Navigasi area pelanggan">
        <div>
            <div class="kc-sidebar-brand">
                <a href="{{ route('home') }}" aria-label="Beranda KirimCepat">
                    <x-brand-logo variant="orange" />
                </a>
            </div>

            <div class="kc-sidebar-label">AREA PELANGGAN</div>

            <nav class="kc-sidebar-nav">
                <a href="{{ route('customer.dashboard') }}" class="kc-nav-item is-active">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1.2"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.2"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.2"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.2"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="#buat-pengiriman" class="kc-nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Buat pengiriman</span>
                </a>

                <a href="#riwayat-pengiriman" class="kc-nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="12 7 12 12 15.5 14"/>
                    </svg>
                    <span>Riwayat pengiriman</span>
                </a>

                <a href="#pantau-paketmu" class="kc-nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7.5"/>
                        <line x1="20" y1="20" x2="16.4" y2="16.4"/>
                    </svg>
                    <span>Lacak paket</span>
                </a>
            </nav>

            <div class="kc-help-card">
                <svg class="kc-help-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M9.5 9.4a2.6 2.6 0 0 1 5 .9c0 1.7-2.5 2.2-2.5 3.7"/>
                    <circle cx="12" cy="17.2" r="0.6" fill="currentColor"/>
                </svg>
                <div class="kc-help-title">Butuh bantuan?</div>
                <p class="kc-help-desc">Tim kami siap membantu pengirimanmu.</p>
                <a href="{{ route('home') }}#bantuan" class="kc-help-link">
                    <span>Hubungi kami</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="kc-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="kc-logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar akun</span>
                </button>
            </form>

            <div class="kc-sidebar-copy">&copy; {{ date('Y') }} KirimCepat</div>
        </div>
    </aside>

    <div class="kc-sidebar-backdrop" id="kcSidebarBackdrop"></div>

    {{-- MAIN WORKSPACE --}}
    <main class="kc-main">
        <div class="kc-main-inner">
            {{-- TOP HEADER BAR --}}
            <header class="kc-topbar">
                <div class="kc-topbar-left">
                    <button
                        type="button"
                        class="kc-mobile-toggle"
                        id="kcMobileSidebarToggle"
                        aria-label="Buka menu samping"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" y1="7" x2="20" y2="7"/>
                            <line x1="4" y1="12" x2="20" y2="12"/>
                            <line x1="4" y1="17" x2="20" y2="17"/>
                        </svg>
                    </button>

                    <div class="kc-breadcrumb">
                        Workspace <span>/</span> <strong>Pelanggan</strong>
                    </div>
                </div>

                <div class="kc-topbar-right">
                    <span class="kc-region-pill">Jawa Timur</span>

                    <a href="#pantau-paketmu" class="kc-bell-btn" aria-label="Notifikasi pengiriman">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                    </a>

                    <div class="kc-user-block">
                        <div class="kc-user-name">{{ $user->name }}</div>
                        <div class="kc-user-role">Akun pelanggan</div>
                    </div>
                </div>
            </header>

            {{-- GREETING ROW --}}
            <section class="kc-greeting-row">
                <div>
                    <h1 class="kc-greeting-title">Halo, {{ $firstName }}. Siap kirim hari ini?</h1>
                    <p class="kc-greeting-sub">Kelola pengirimanmu dengan mudah, dari penjemputan sampai tujuan.</p>
                </div>
                <div class="kc-greeting-date">{{ $formattedDate }}</div>
            </section>

            {{-- FLASH MESSAGES --}}
            @if (session('status'))
                <div class="kc-alert kc-alert--success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="kc-alert kc-alert--danger" role="alert">
                    <strong>Periksa kembali data pengiriman Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- KPI SUMMARY CARDS --}}
            <section class="kc-kpi-grid" aria-label="Ringkasan pengiriman">
                <article class="kc-kpi-card">
                    <div>
                        <div class="kc-kpi-label">Paket aktif</div>
                        <div class="kc-kpi-value">{{ $activeCount }}</div>
                        <div class="kc-kpi-caption">Dalam proses pengiriman</div>
                    </div>
                    <span class="kc-kpi-icon kc-kpi-icon--orange" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                            <line x1="12" y1="22.08" x2="12" y2="12"/>
                        </svg>
                    </span>
                </article>

                <article class="kc-kpi-card">
                    <div>
                        <div class="kc-kpi-label">Paket selesai</div>
                        <div class="kc-kpi-value">{{ $completedCount }}</div>
                        <div class="kc-kpi-caption">Sudah diterima dengan aman</div>
                    </div>
                    <span class="kc-kpi-icon kc-kpi-icon--green" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                </article>

                <article class="kc-kpi-card">
                    <div>
                        <div class="kc-kpi-label">Total pengiriman</div>
                        <div class="kc-kpi-value">{{ $totalCount }}</div>
                        <div class="kc-kpi-caption">Seluruh pengirimanmu</div>
                    </div>
                    <span class="kc-kpi-icon kc-kpi-icon--orange" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <polyline points="12 7 12 12 15 14"/>
                        </svg>
                    </span>
                </article>
            </section>

            {{-- CREATE SHIPMENT + ESTIMASI ONGKIR --}}
            <section class="kc-workspace-grid" id="buat-pengiriman">
                <div class="kc-card">
                    <h2 class="kc-card-title">Buat pengiriman baru</h2>
                    <p class="kc-card-sub">Lengkapi detailnya, selanjutnya biar kami yang urus.</p>

                    <form id="kcCreateShipmentForm" method="POST" action="{{ route('customer.shipments.store') }}">
                        @csrf

                        {{-- 01 PENGIRIM --}}
                        <div class="kc-form-section">
                            <div class="kc-form-section-head">
                                <span class="kc-form-section-title">01 Pengirim</span>
                                <button
                                    type="button"
                                    class="kc-use-account-btn"
                                    id="kcUseAccountBtn"
                                    data-account-name="{{ $user->name }}"
                                >
                                    Gunakan data akun
                                </button>
                            </div>

                            <div class="kc-form-grid-2">
                                <div class="kc-field">
                                    <label for="sender_name" class="kc-label">Nama pengirim</label>
                                    <input
                                        type="text"
                                        id="sender_name"
                                        name="sender_name"
                                        class="kc-input @error('sender_name') is-invalid @enderror"
                                        value="{{ old('sender_name', $user->name) }}"
                                        placeholder="Rizky Pratama"
                                        required
                                    >
                                    @error('sender_name')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kc-field">
                                    <label for="sender_phone" class="kc-label">Nomor telepon</label>
                                    <input
                                        type="text"
                                        id="sender_phone"
                                        name="sender_phone"
                                        class="kc-input @error('sender_phone') is-invalid @enderror"
                                        value="{{ old('sender_phone') }}"
                                        placeholder="0812 3456 7890"
                                        required
                                    >
                                    @error('sender_phone')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="kc-field kc-field--flush">
                                <label for="sender_address" class="kc-label">Alamat penjemputan</label>
                                <input
                                    type="text"
                                    id="sender_address"
                                    name="sender_address"
                                    class="kc-input @error('sender_address') is-invalid @enderror"
                                    value="{{ old('sender_address') }}"
                                    placeholder="Jl. Raya Darmo No. 28, Surabaya"
                                    required
                                >
                                @error('sender_address')
                                    <div class="kc-field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- 02 PENERIMA --}}
                        <div class="kc-form-section">
                            <div class="kc-form-section-head">
                                <span class="kc-form-section-title">02 Penerima</span>
                            </div>

                            <div class="kc-form-grid-2">
                                <div class="kc-field">
                                    <label for="recipient_name" class="kc-label">Nama penerima</label>
                                    <input
                                        type="text"
                                        id="recipient_name"
                                        name="recipient_name"
                                        class="kc-input @error('recipient_name') is-invalid @enderror"
                                        value="{{ old('recipient_name') }}"
                                        placeholder="Nadia Putri"
                                        required
                                    >
                                    @error('recipient_name')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kc-field">
                                    <label for="recipient_phone" class="kc-label">Nomor telepon</label>
                                    <input
                                        type="text"
                                        id="recipient_phone"
                                        name="recipient_phone"
                                        class="kc-input @error('recipient_phone') is-invalid @enderror"
                                        value="{{ old('recipient_phone') }}"
                                        placeholder="0857 2345 6789"
                                        required
                                    >
                                    @error('recipient_phone')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="kc-form-grid-2">
                                <div class="kc-field kc-field--flush">
                                    <label for="recipient_city" class="kc-label">Kota tujuan &middot; Jawa Timur</label>
                                    <div class="kc-select-wrap">
                                        <select
                                            id="recipient_city"
                                            name="recipient_city"
                                            class="kc-select @error('recipient_city') is-invalid @enderror"
                                            required
                                        >
                                            @foreach ($cityTariffs as $city => $rate)
                                                <option value="{{ $city }}" @selected(old('recipient_city', 'Malang') === $city)>
                                                    {{ $city }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <svg class="kc-select-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    @error('recipient_city')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kc-field kc-field--flush">
                                    <label for="recipient_address" class="kc-label">Alamat lengkap penerima</label>
                                    <input
                                        type="text"
                                        id="recipient_address"
                                        name="recipient_address"
                                        class="kc-input @error('recipient_address') is-invalid @enderror"
                                        value="{{ old('recipient_address') }}"
                                        placeholder="Jl. Ijen No. 15, Klojen, 65111"
                                        required
                                    >
                                    @error('recipient_address')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- 03 DETAIL PAKET --}}
                        <div class="kc-form-section">
                            <div class="kc-form-section-head">
                                <span class="kc-form-section-title">03 Detail paket</span>
                            </div>

                            <div class="kc-form-grid-4">
                                <div class="kc-field kc-field--flush">
                                    <label for="actual_weight" class="kc-label">Berat aktual (kg)</label>
                                    <input
                                        type="number"
                                        id="actual_weight"
                                        name="actual_weight"
                                        class="kc-input @error('actual_weight') is-invalid @enderror"
                                        value="{{ old('actual_weight', '1.4') }}"
                                        min="0.1"
                                        max="500"
                                        step="0.1"
                                        required
                                    >
                                    @error('actual_weight')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kc-field kc-field--flush">
                                    <label for="length" class="kc-label">Panjang (cm)</label>
                                    <input
                                        type="number"
                                        id="length"
                                        name="length"
                                        class="kc-input @error('length') is-invalid @enderror"
                                        value="{{ old('length', '30') }}"
                                        min="1"
                                        max="500"
                                        step="1"
                                        required
                                    >
                                    @error('length')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kc-field kc-field--flush">
                                    <label for="width" class="kc-label">Lebar (cm)</label>
                                    <input
                                        type="number"
                                        id="width"
                                        name="width"
                                        class="kc-input @error('width') is-invalid @enderror"
                                        value="{{ old('width', '20') }}"
                                        min="1"
                                        max="500"
                                        step="1"
                                        required
                                    >
                                    @error('width')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kc-field kc-field--flush">
                                    <label for="height" class="kc-label">Tinggi (cm)</label>
                                    <input
                                        type="number"
                                        id="height"
                                        name="height"
                                        class="kc-input @error('height') is-invalid @enderror"
                                        value="{{ old('height', '20') }}"
                                        min="1"
                                        max="500"
                                        step="1"
                                        required
                                    >
                                    @error('height')
                                        <div class="kc-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- RIGHT ESTIMASI ONGKIR CARD --}}
                <aside class="kc-estimator-card" aria-label="Estimasi ongkir">
                    <div>
                        <span class="kc-estimator-eyebrow">ESTIMASI ONGKIR</span>
                        <h2 class="kc-estimator-heading">Transparan sejak awal.</h2>
                        <div class="kc-estimator-route" id="kcEstRoute">Surabaya &rarr; Malang</div>
                        <div class="kc-estimator-meta">Jawa Timur &middot; Next Day &middot; 1&ndash;2 hari</div>

                        <div class="kc-estimator-divider"></div>

                        <div class="kc-estimator-rows">
                            <div class="kc-estimator-row">
                                <span>Berat aktual</span>
                                <strong id="kcEstActual">1,4 kg</strong>
                            </div>
                            <div class="kc-estimator-row">
                                <span>Berat volumetrik</span>
                                <strong id="kcEstVolumetric">2 kg</strong>
                            </div>
                            <div class="kc-estimator-row">
                                <span>Berat ditagihkan</span>
                                <strong id="kcEstChargeable">2 kg</strong>
                            </div>
                            <div class="kc-estimator-row">
                                <span>Tarif zona / kg</span>
                                <strong id="kcEstTariff">Rp8.000</strong>
                            </div>
                        </div>

                        <div class="kc-formula-box">
                            <div id="kcEstFormulaLine">30 &times; 20 &times; 20 / 6000 = 2 kg volumetrik</div>
                            <div>Pembulatan ke atas dari berat terbesar.</div>
                            <div class="kc-formula-calc" id="kcEstFormulaCalc">2 kg &times; Rp8.000 = Rp16.000</div>
                        </div>
                    </div>

                    <div>
                        <div class="kc-total-label">Total estimasi</div>
                        <div class="kc-total-price" id="kcEstTotal">Rp16.000</div>

                        <button type="submit" form="kcCreateShipmentForm" class="kc-btn-submit">
                            <span>Buat pengiriman</span>
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M3.5 8H12.5M12.5 8L8.5 4M12.5 8L8.5 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <p class="kc-estimator-footnote">Tarif zona Jawa Timur dihitung otomatis saat pengiriman dibuat.</p>
                    </div>
                </aside>
            </section>

            {{-- PANTAU PAKETMU (TRACKING TIMELINE) --}}
            <section class="kc-card kc-track-card" id="pantau-paketmu" aria-label="Pantau paketmu">
                <div class="kc-track-head">
                    <div>
                        <h2 class="kc-card-title">Pantau paketmu</h2>
                        @if ($trackedShipment)
                            <p class="kc-card-sub">
                                {{ $trackedShipment->tracking_number }} &middot; {{ $trackedShipment->recipient_name }} &middot; {{ $trackedShipment->sender_city }} &rarr; {{ $trackedShipment->recipient_city }}
                            </p>
                        @else
                            <p class="kc-card-sub">Belum ada paket aktif untuk dilacak.</p>
                        @endif
                    </div>

                    @if ($trackedShipment)
                        <div class="kc-track-eta">
                            @if ($trackedShipment->isDelivered())
                                Paket telah diterima
                            @elseif ($trackedShipment->estimated_delivery)
                                Estimasi tiba {{ $trackedShipment->estimated_delivery->locale('id')->translatedFormat('j M') }}
                            @else
                                Dalam proses pengiriman
                            @endif
                        </div>
                    @endif
                </div>

                @if ($trackedShipment)
                    <div class="kc-stepper" role="list">
                        @foreach (Shipment::STATUSES as $stepStatus)
                            @php
                                $stepRank = Shipment::STATUS_SEQUENCE[$stepStatus];
                                $isDone = $stepRank < $trackedRank;
                                $isCurrent = $stepRank === $trackedRank;
                                $isPassed = $stepRank < $trackedRank;
                                $stepClass = $isDone ? 'is-done is-passed' : ($isCurrent ? 'is-current' : 'is-pending');
                                $logEntry = $trackedLogByStatus[$stepStatus] ?? null;
                            @endphp
                            <div class="kc-step {{ $stepClass }}" role="listitem">
                                <div class="kc-step-line" aria-hidden="true"></div>
                                <div class="kc-step-dot" aria-hidden="true"></div>
                                <div class="kc-step-name">{{ $statusLabels[$stepStatus] }}</div>
                                <div class="kc-step-time">
                                    @if ($logEntry)
                                        {{ $logEntry->created_at->locale('id')->translatedFormat('j M, H.i') }}
                                    @elseif ($isCurrent)
                                        {{ $trackedShipment->updated_at->locale('id')->translatedFormat('j M, H.i') }}
                                    @elseif ($isDone)
                                        Selesai
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="kc-empty-track">
                        Buat pengiriman pertamamu pada formulir di atas untuk memantau perjalanan paket secara real-time di sini.
                    </div>
                @endif
            </section>

            {{-- RIWAYAT PENGIRIMAN --}}
            <section class="kc-card kc-history-card" id="riwayat-pengiriman" aria-label="Riwayat pengiriman">
                <div class="kc-history-head">
                    <div>
                        <h2 class="kc-card-title">Riwayat pengiriman</h2>
                        <p class="kc-card-sub">Hanya pengiriman dari akunmu yang ditampilkan.</p>
                    </div>

                    <form method="GET" action="{{ route('customer.dashboard') }}#riwayat-pengiriman" class="kc-history-filters">
                        @if ($trackedShipment && request('track') === $trackedShipment->tracking_number)
                            <input type="hidden" name="track" value="{{ $trackedShipment->tracking_number }}">
                        @endif
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            class="kc-search-input"
                            placeholder="Cari nomor resi..."
                            aria-label="Cari nomor resi"
                        >

                        <div class="kc-select-wrap">
                            <select
                                name="status"
                                id="kcStatusFilter"
                                class="kc-select kc-filter-select"
                                aria-label="Filter status pengiriman"
                            >
                                <option value="">Semua status</option>
                                @foreach ($statuses as $statusOption)
                                    <option value="{{ $statusOption }}" @selected($selectedStatus === $statusOption)>
                                        {{ $statusLabels[$statusOption] }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="kc-select-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </form>
                </div>

                @if ($shipments->isEmpty())
                    <div class="kc-empty-table">
                        @if ($search !== '' || $selectedStatus !== '')
                            Tidak ada pengiriman yang cocok dengan filter pencarian Anda.
                        @else
                            Belum ada riwayat pengiriman pada akun ini.
                        @endif
                    </div>
                @else
                    <div class="kc-table-wrap">
                        <table class="kc-table">
                            <thead>
                                <tr>
                                    <th>Nomor resi</th>
                                    <th>Tanggal</th>
                                    <th>Penerima</th>
                                    <th>Tujuan</th>
                                    <th>Status</th>
                                    <th>Ongkir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($shipments as $shipment)
                                    @php
                                        $pillModifier = strtolower($shipment->status);
                                        $isTracked = $trackedShipment && $trackedShipment->id === $shipment->id;
                                        $detailPayload = [
                                            'tracking_number' => $shipment->tracking_number,
                                            'status' => $shipment->status,
                                            'status_label' => $statusLabels[$shipment->status] ?? $shipment->status,
                                            'sender_name' => $shipment->sender_name,
                                            'sender_phone' => $shipment->sender_phone,
                                            'sender_address' => $shipment->sender_address,
                                            'sender_city' => $shipment->sender_city,
                                            'recipient_name' => $shipment->recipient_name,
                                            'recipient_phone' => $shipment->recipient_phone,
                                            'recipient_address' => $shipment->recipient_address,
                                            'recipient_city' => $shipment->recipient_city,
                                            'service_type' => $shipment->service_type,
                                            'actual_weight' => rtrim(rtrim(number_format((float) $shipment->actual_weight, 2, ',', '.'), '0'), ','),
                                            'volumetric_weight' => rtrim(rtrim(number_format((float) $shipment->volumetric_weight, 2, ',', '.'), '0'), ','),
                                            'chargeable_weight' => rtrim(rtrim(number_format((float) $shipment->chargeable_weight, 2, ',', '.'), '0'), ','),
                                            'shipping_cost_formatted' => 'Rp'.number_format((float) $shipment->shipping_cost, 0, ',', '.'),
                                            'track_url' => route('customer.dashboard', array_filter([
                                                'track' => $shipment->tracking_number,
                                                'search' => $search !== '' ? $search : null,
                                                'status' => $selectedStatus !== '' ? $selectedStatus : null,
                                            ])).'#pantau-paketmu',
                                            'logs' => $shipment->logs->map(fn ($log) => [
                                                'status_label' => $statusLabels[$log->status] ?? $log->status,
                                                'location' => $log->location,
                                                'description' => $log->description,
                                                'time' => $log->created_at->locale('id')->translatedFormat('j M, H.i'),
                                            ])->values()->all(),
                                        ];
                                    @endphp
                                    <tr class="{{ $isTracked ? 'is-tracked' : '' }}">
                                        <td class="kc-resi-code">{{ $shipment->tracking_number }}</td>
                                        <td class="kc-cell-muted">{{ $shipment->created_at->locale('id')->translatedFormat('j M Y') }}</td>
                                        <td>{{ $shipment->recipient_name }}</td>
                                        <td class="kc-cell-muted">{{ $shipment->recipient_city }}</td>
                                        <td>
                                            <span class="kc-status-pill kc-status-pill--{{ $pillModifier }}">
                                                {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                                            </span>
                                        </td>
                                        <td>Rp{{ number_format((float) $shipment->shipping_cost, 0, ',', '.') }}</td>
                                        <td>
                                            <button
                                                type="button"
                                                class="kc-detail-link"
                                                data-shipment-detail='@json($detailPayload)'
                                            >
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="kc-history-footer">
                        @if ($shipments->hasPages())
                            {{ $shipments->links('vendor.pagination.kirimcepat') }}
                        @else
                            <div class="kc-pagination-bar">
                                <div>
                                    Menampilkan {{ $shipments->firstItem() ?? 0 }}&ndash;{{ $shipments->lastItem() ?? 0 }} dari {{ $shipments->total() }} pengiriman
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </section>

            <footer class="kc-main-footer">
                <span>KirimCepat &middot; Ekspedisi andalan Jawa Timur</span>
                <span>Workspace Pelanggan &middot; Jawa Timur</span>
            </footer>
        </div>
    </main>
</div>

{{-- SHIPMENT DETAIL MODAL --}}
<div class="kc-modal-overlay" id="kcDetailModal" role="dialog" aria-modal="true" aria-labelledby="kcModalTracking">
    <div class="kc-modal">
        <div class="kc-modal-head">
            <div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <h3 class="kc-card-title" id="kcModalTracking">-</h3>
                    <span class="kc-status-pill kc-status-pill--dibuat" id="kcModalStatusPill">-</span>
                </div>
                <p class="kc-card-sub" id="kcModalMeta">-</p>
            </div>
            <button type="button" class="kc-modal-close" id="kcDetailModalClose" aria-label="Tutup detail">&times;</button>
        </div>

        <div class="kc-modal-grid">
            <div class="kc-modal-box">
                <div class="kc-modal-box-label">Pengirim</div>
                <div class="kc-modal-box-title" id="kcModalSenderName">-</div>
                <div class="kc-modal-box-meta" id="kcModalSenderMeta">-</div>
            </div>

            <div class="kc-modal-box">
                <div class="kc-modal-box-label">Penerima</div>
                <div class="kc-modal-box-title" id="kcModalRecipientName">-</div>
                <div class="kc-modal-box-meta" id="kcModalRecipientMeta">-</div>
            </div>
        </div>

        <div class="kc-modal-box" style="margin-top:14px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <div class="kc-modal-box-label">Detail Paket</div>
                <div class="kc-modal-box-meta" id="kcModalPackageMeta">-</div>
            </div>
            <div style="text-align:right;">
                <div class="kc-modal-box-label">Total Ongkir</div>
                <div class="kc-modal-box-title" id="kcModalCost" style="font-size:16px;">-</div>
            </div>
        </div>

        <div class="kc-modal-logs">
            <div class="kc-modal-logs-title">Riwayat Status</div>
            <div id="kcModalLogsList"></div>
        </div>

        <div class="kc-modal-actions">
            <button type="button" class="kc-btn-outline" id="kcDetailModalCloseFooter">Tutup</button>
            <a href="#pantau-paketmu" class="kc-btn-orange-sm" id="kcModalTrackLink">Pantau di Timeline</a>
        </div>
    </div>
</div>

<script type="application/json" id="kcCityTariffsData">@json($cityTariffs)</script>
<script src="{{ asset('js/kirimcepat-customer.js') }}" defer></script>
</body>
</html>
