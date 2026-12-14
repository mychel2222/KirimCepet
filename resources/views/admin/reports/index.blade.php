@extends('layouts.admin')

@section('title', 'Laporan Pengiriman — KirimCepat Admin')

@section('breadcrumb')
    / <strong>Laporan</strong>
@endsection

@section('content')
    <div class="kc-page-header">
        <div>
            <h1 class="kc-page-title">Laporan pengiriman</h1>
            <p class="kc-page-sub">
                Periode aktif: <strong>{{ $startDate->format('d M Y') }}</strong> s/d <strong>{{ $endDate->format('d M Y') }}</strong>
            </p>
        </div>

        <a
            href="{{ route('admin.reports.export', [
                'period' => $period,
                'start_date' => $period === \App\Http\Requests\Admin\ReportFilterRequest::PERIOD_CUSTOM ? $startDate->toDateString() : null,
                'end_date' => $period === \App\Http\Requests\Admin\ReportFilterRequest::PERIOD_CUSTOM ? $endDate->toDateString() : null,
            ]) }}"
            class="kc-btn kc-btn--orange"
        >
            <span>Unduh Laporan (CSV)</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="kc-alert kc-alert--danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Filter Periode & Rentang Tanggal Khusus --}}
    <section class="kc-card">
        <div class="kc-period-bar">
            <div class="kc-period-tabs" role="navigation" aria-label="Filter periode laporan">
                <a
                    href="{{ route('admin.reports.index', ['period' => 'today']) }}"
                    class="kc-period-tab {{ $period === 'today' ? 'kc-period-tab--active' : '' }}"
                >
                    Hari ini
                </a>
                <a
                    href="{{ route('admin.reports.index', ['period' => '7days']) }}"
                    class="kc-period-tab {{ $period === '7days' ? 'kc-period-tab--active' : '' }}"
                >
                    7 hari terakhir
                </a>
                <a
                    href="{{ route('admin.reports.index', ['period' => '30days']) }}"
                    class="kc-period-tab {{ $period === '30days' ? 'kc-period-tab--active' : '' }}"
                >
                    30 hari terakhir
                </a>
                <a
                    href="{{ route('admin.reports.index', ['period' => 'this_month']) }}"
                    class="kc-period-tab {{ $period === 'this_month' ? 'kc-period-tab--active' : '' }}"
                >
                    Bulan ini
                </a>
            </div>

            <form method="GET" action="{{ route('admin.reports.index') }}" class="kc-custom-range-form">
                <input type="hidden" name="period" value="custom">
                <label for="start_date" class="kc-label" style="margin:0;">Rentang:</label>
                <input
                    id="start_date"
                    type="date"
                    name="start_date"
                    value="{{ old('start_date', $startDate->toDateString()) }}"
                    class="kc-input kc-input--date"
                    required
                >
                <span style="font-size:0.75rem;color:#64748B;">s/d</span>
                <input
                    id="end_date"
                    type="date"
                    name="end_date"
                    value="{{ old('end_date', $endDate->toDateString()) }}"
                    class="kc-input kc-input--date"
                    required
                >
                <button type="submit" class="kc-btn kc-btn--dark kc-btn--sm">Terapkan</button>
            </form>
        </div>
    </section>

    {{-- Ringkasan Periode --}}
    <section class="kc-kpi-grid" aria-label="Ringkasan laporan">
        <div class="kc-kpi-card">
            <div class="kc-kpi-label">Total Pengiriman</div>
            <div class="kc-kpi-value">{{ number_format($totalShipments) }}</div>
            <div class="kc-kpi-sub">{{ $startDate->format('d M Y') }} &ndash; {{ $endDate->format('d M Y') }}</div>
        </div>

        <div class="kc-kpi-card">
            <div class="kc-kpi-label">Total Biaya Pengiriman</div>
            <div class="kc-kpi-value kc-kpi-value--orange">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="kc-kpi-sub">Akumulasi biaya kirim pada periode terpilih</div>
        </div>

        <div class="kc-kpi-card">
            <div class="kc-kpi-label">Selesai Diterima</div>
            <div class="kc-kpi-value">{{ number_format($statusCounts[\App\Models\Shipment::STATUS_DITERIMA]) }}</div>
            <div class="kc-kpi-sub">
                {{ number_format($totalShipments - $statusCounts[\App\Models\Shipment::STATUS_DITERIMA]) }} pengiriman masih diproses
            </div>
        </div>
    </section>

    {{-- Jumlah Pengiriman per Status --}}
    <section class="kc-card">
        <h2 class="kc-card-title">Pengiriman Berdasarkan Status</h2>
        <p class="kc-card-sub">Distribusi status pada periode {{ $startDate->format('d M Y') }} s/d {{ $endDate->format('d M Y') }}.</p>

        <div class="kc-status-grid" style="margin-top:1rem;">
            @foreach ($statusCounts as $statusName => $count)
                <div class="kc-status-tile">
                    <span class="kc-badge kc-badge--{{ $statusName }}">{{ $statusName }}</span>
                    <div class="kc-status-tile-count">{{ number_format($count) }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="kc-detail-grid">
        {{-- Rekap Harian Berdasarkan Periode --}}
        <section class="kc-table-card">
            <div style="padding:1.25rem 1.375rem;border-bottom:1px solid var(--kc-border);">
                <h2 class="kc-card-title">Rekapitulasi Harian</h2>
                <p class="kc-card-sub">Volume pengiriman dan biaya per tanggal dalam periode laporan.</p>
            </div>

            <div class="kc-table-wrap">
                <table class="kc-table">
                    <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Total Pengiriman</th>
                        <th>Diterima</th>
                        <th style="text-align:right;">Total Biaya</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($dailyRecap as $day)
                        <tr>
                            <td style="font-weight:700;">{{ $day['label'] }}</td>
                            <td>{{ number_format($day['total']) }} paket</td>
                            <td>{{ number_format($day['delivered']) }} paket</td>
                            <td style="text-align:right;font-weight:700;">
                                Rp{{ number_format($day['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:2rem 1rem;color:#64748B;">
                                Belum ada data rekap pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Rekap Pengiriman Berdasarkan Kurir --}}
        <section class="kc-table-card">
            <div style="padding:1.25rem 1.375rem;border-bottom:1px solid var(--kc-border);">
                <h2 class="kc-card-title">Pengiriman Berdasarkan Kurir</h2>
                <p class="kc-card-sub">Distribusi pengiriman per kurir pada periode yang dipilih.</p>
            </div>

            <div class="kc-table-wrap">
                <table class="kc-table">
                    <thead>
                    <tr>
                        <th>Kurir</th>
                        <th>Total</th>
                        <th>Diterima</th>
                        <th style="text-align:right;">Total Biaya</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($courierBreakdown as $row)
                        <tr>
                            <td>
                                <div style="font-weight:700;">
                                    {{ $row->courier_name ?? 'Belum ditugaskan' }}
                                </div>
                                @if ($row->courier_area)
                                    <div class="kc-muted-sub">{{ $row->courier_area }}</div>
                                @endif
                            </td>
                            <td>{{ number_format((int) $row->total_shipments) }}</td>
                            <td>{{ number_format((int) $row->delivered_shipments) }}</td>
                            <td style="text-align:right;font-weight:700;">
                                Rp{{ number_format((float) $row->total_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:2rem 1rem;color:#64748B;">
                                Belum ada data pengiriman untuk kurir pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
