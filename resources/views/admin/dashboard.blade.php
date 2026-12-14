@extends('layouts.admin')

@section('title', 'Dashboard Admin — KirimCepat')

@section('content')
    <div class="kc-page-header">
        <div>
            <h1 class="kc-page-title">Semua pengiriman, dalam kendali.</h1>
            <p class="kc-page-sub">
                Ringkasan operasional aktual untuk {{ auth()->user()->name }} per {{ now()->format('d M Y') }}.
            </p>
        </div>

        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            <a href="{{ route('admin.shipments.index') }}" class="kc-btn kc-btn--orange">
                <span>Semua Pengiriman</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="kc-btn kc-btn--dark">
                <span>Lihat Laporan</span>
            </a>
        </div>
    </div>

    {{-- Main Operational KPIs --}}
    <section class="kc-kpi-grid" aria-label="Statistik utama dashboard">
        <div class="kc-kpi-card">
            <div class="kc-kpi-label">Total Seluruh Pengiriman</div>
            <div class="kc-kpi-value">{{ number_format($totalShipments) }}</div>
            <div class="kc-kpi-sub">Akumulasi seluruh resi tercatat di sistem</div>
        </div>

        <div class="kc-kpi-card">
            <div class="kc-kpi-label">Pengiriman Hari Ini</div>
            <div class="kc-kpi-value kc-kpi-value--orange">{{ number_format($todayShipments) }}</div>
            <div class="kc-kpi-sub">Pengiriman yang dibuat pada {{ now()->format('d M Y') }}</div>
        </div>

        <div class="kc-kpi-card">
            <div class="kc-kpi-label">Kurir Aktif / Tersedia</div>
            <div class="kc-kpi-value">{{ number_format($activeCouriers) }}</div>
            <div class="kc-kpi-sub">
                {{ number_format($availableCouriers) }} tersedia &middot; {{ number_format($onRouteCouriers) }} di jalan
            </div>
        </div>
    </section>

    {{-- Shipment Status Distribution --}}
    <section class="kc-card" aria-label="Statistik status pengiriman">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;margin-bottom:1rem;">
            <div>
                <h2 class="kc-card-title">Distribusi Status Pengiriman</h2>
                <p class="kc-card-sub">Jumlah pengiriman aktual pada masing-masing tahap operasional.</p>
            </div>
            <span class="kc-region-pill">{{ number_format($totalShipments) }} Total Resi</span>
        </div>

        <div class="kc-status-grid">
            <div class="kc-status-tile">
                <span class="kc-badge kc-badge--DIBUAT">DIBUAT</span>
                <div class="kc-status-tile-count">{{ number_format($statusCounts[\App\Models\Shipment::STATUS_DIBUAT]) }}</div>
                <div class="kc-muted-sub">Menunggu penjemputan</div>
            </div>

            <div class="kc-status-tile">
                <span class="kc-badge kc-badge--DIJEMPUT">DIJEMPUT</span>
                <div class="kc-status-tile-count">{{ number_format($statusCounts[\App\Models\Shipment::STATUS_DIJEMPUT]) }}</div>
                <div class="kc-muted-sub">Dalam penjemputan</div>
            </div>

            <div class="kc-status-tile">
                <span class="kc-badge kc-badge--TRANSIT">TRANSIT</span>
                <div class="kc-status-tile-count">{{ number_format($statusCounts[\App\Models\Shipment::STATUS_TRANSIT]) }}</div>
                <div class="kc-muted-sub">Berada di hub</div>
            </div>

            <div class="kc-status-tile">
                <span class="kc-badge kc-badge--DIANTAR">DIANTAR</span>
                <div class="kc-status-tile-count">{{ number_format($statusCounts[\App\Models\Shipment::STATUS_DIANTAR]) }}</div>
                <div class="kc-muted-sub">Menuju penerima</div>
            </div>

            <div class="kc-status-tile kc-status-tile--dark">
                <span class="kc-badge kc-badge--DITERIMA">DITERIMA</span>
                <div class="kc-status-tile-count">{{ number_format($statusCounts[\App\Models\Shipment::STATUS_DITERIMA]) }}</div>
                <div class="kc-muted-sub" style="color:#94A3B8;">Selesai terkirim</div>
            </div>
        </div>
    </section>

    {{-- Recent Shipments --}}
    <section class="kc-table-card">
        <div style="padding:1.25rem 1.375rem;border-bottom:1px solid var(--kc-border);display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
            <div>
                <h2 class="kc-card-title">Pengiriman Terbaru</h2>
                <p class="kc-card-sub">Daftar pengiriman terakhir yang masuk ke sistem.</p>
            </div>
            <a href="{{ route('admin.shipments.index') }}" class="kc-detail-link">
                Lihat semua pengiriman &rarr;
            </a>
        </div>

        <div class="kc-table-wrap">
            <table class="kc-table">
                <thead>
                <tr>
                    <th>Nomor Resi</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($recentShipments as $shipment)
                    <tr>
                        <td class="kc-resi">{{ $shipment->tracking_number }}</td>
                        <td style="font-weight:700;">{{ $shipment->sender_name }}</td>
                        <td style="font-weight:700;">{{ $shipment->recipient_name }}</td>
                        <td>{{ $shipment->recipient_city }}</td>
                        <td>
                            <span class="kc-badge kc-badge--{{ $shipment->status }}">{{ $shipment->status }}</span>
                        </td>
                        <td>
                            <div>{{ $shipment->created_at?->format('d M Y') }}</div>
                            <div class="kc-muted-sub">{{ $shipment->created_at?->format('H:i') }} WIB</div>
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a href="{{ route('admin.shipments.show', $shipment) }}" class="kc-detail-link">
                                Detail &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:2.25rem 1rem;color:#64748B;">
                            Belum ada data pengiriman terbaru.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
