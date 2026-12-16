<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Pengiriman - KirimCepat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/kirimcepat-tracking.css') }}">
</head>
<body>

<header class="tracking-header">
    <a href="{{ route('home') }}" class="tracking-logo">
        <x-brand-logo variant="orange" />
    </a>

    <a href="{{ route('tracking.index') }}" class="tracking-login">
        Lacak Resi Lain
    </a>
</header>

<main class="tracking-main tracking-detail-main">

    <a href="{{ route('tracking.index') }}" class="tracking-back">
        ← Kembali ke pencarian
    </a>

    @if (!$shipment)

        <section class="tracking-not-found">
            <div>📦</div>
            <h1>Pengiriman Tidak Ditemukan</h1>

            <p>
                Nomor resi tidak ditemukan.
                Periksa kembali nomor resi yang Anda masukkan.
            </p>

            <a href="{{ route('tracking.index') }}">
                Coba Lagi
            </a>
        </section>

    @else

        <section class="tracking-result-header">
            <div>
                <span class="tracking-eyebrow">HASIL PELACAKAN</span>
                <h1>Detail Pengiriman</h1>

                <p>
                    Nomor Resi:
                    <strong>{{ $shipment->tracking_number }}</strong>
                </p>
            </div>

            <span class="tracking-status-badge">
                {{ $shipment->status }}
            </span>
        </section>

        <section class="tracking-detail-grid">

            <article class="tracking-card">
                <h2>Informasi Pengiriman</h2>

                <div class="tracking-info-row">
                    <span>Nomor Resi</span>
                    <strong>{{ $shipment->tracking_number }}</strong>
                </div>

                <div class="tracking-info-row">
                    <span>Layanan</span>
                    <strong>{{ $shipment->service_type }}</strong>
                </div>

                <div class="tracking-info-row">
                    <span>Berat Paket</span>
                    <strong>{{ number_format((float) $shipment->chargeable_weight, 2, ',', '.') }} kg</strong>
                </div>

                <div class="tracking-info-row">
                    <span>Biaya Pengiriman</span>
                    <strong>
                        Rp{{ number_format((float) $shipment->shipping_cost, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="tracking-info-row">
                    <span>Tanggal Dibuat</span>
                    <strong>{{ $shipment->created_at?->format('d/m/Y H:i') ?? '-' }}</strong>
                </div>
            </article>

            <article class="tracking-card">
                <h2>Informasi Penerima dan Pengirim</h2>

                <div class="tracking-person">
                    <span>Pengirim</span>
                    <strong>{{ $shipment->sender_name }}</strong>
                    <p>{{ $shipment->sender_city }}</p>
                </div>

                <div class="tracking-person">
                    <span>Penerima</span>
                    <strong>{{ $shipment->recipient_name }}</strong>
                    <p>{{ $shipment->recipient_city }}</p>
                </div>
            </article>

        </section>

        <section class="tracking-card tracking-timeline-card">
            <h2>Perjalanan Paket</h2>

            <div class="tracking-timeline">

                @php
                    $statusLabels = [
                        'DIBUAT' => 'Pengiriman dibuat',
                        'DIJEMPUT' => 'Paket telah dijemput',
                        'TRANSIT' => 'Paket dalam perjalanan',
                        'DIANTAR' => 'Paket sedang diantar',
                        'DITERIMA' => 'Paket telah diterima',
                    ];

                    $currentRank = \App\Models\Shipment::STATUS_SEQUENCE[$shipment->status] ?? 0;
                @endphp

                @foreach (\App\Models\Shipment::STATUSES as $status)
                    @php
                        $rank = \App\Models\Shipment::STATUS_SEQUENCE[$status];
                        $completed = $rank <= $currentRank;
                    @endphp

                    <div class="tracking-timeline-item {{ $completed ? 'completed' : '' }}">
                        <div class="tracking-timeline-marker">
                            @if ($completed)
                                ✓
                            @endif
                        </div>

                        <div class="tracking-timeline-content">
                            <strong>{{ $statusLabels[$status] }}</strong>
                            <p>{{ $status }}</p>
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="tracking-log-history">
                <h3>Riwayat Pembaruan</h3>

                @forelse ($shipment->logs as $log)
                    <div class="tracking-log-item">
                        <div>
                            <strong>{{ $log->status }}</strong>
                            @if ($log->location)
                                <p class="tracking-log-location">{{ $log->location }}</p>
                            @endif
                            <p>{{ $log->description ?: ($statusLabels[$log->status] ?? 'Status diperbarui.') }}</p>
                        </div>

                        <small>
                            {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                        </small>
                    </div>
                @empty
                    <p class="tracking-muted">
                        Belum ada catatan pembaruan tambahan.
                    </p>
                @endforelse
            </div>
        </section>

    @endif

</main>

<footer class="tracking-footer">
    KirimCepat &copy; {{ date('Y') }}
</footer>

</body>
</html>
