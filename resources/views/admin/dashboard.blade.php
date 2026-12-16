@extends('layouts.admin')

@section('title', 'Dashboard Admin — KirimCepat')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kirimcepat-admin-ops.css') }}">
@endpush

@php
    use App\Models\Shipment;

    $statusLabels = [
        Shipment::STATUS_DIBUAT => 'Dibuat',
        Shipment::STATUS_DIJEMPUT => 'Dijemput',
        Shipment::STATUS_TRANSIT => 'Transit',
        Shipment::STATUS_DIANTAR => 'Diantar',
        Shipment::STATUS_DITERIMA => 'Diterima',
    ];

    $statusSegClasses = [
        Shipment::STATUS_DIBUAT => 'kc-seg-dibuat',
        Shipment::STATUS_DIJEMPUT => 'kc-seg-dijemput',
        Shipment::STATUS_TRANSIT => 'kc-seg-transit',
        Shipment::STATUS_DIANTAR => 'kc-seg-diantar',
        Shipment::STATUS_DITERIMA => 'kc-seg-diterima',
    ];

    $formatCityCode = static function (string $city) use ($cityCodes): string {
        if (isset($cityCodes[$city])) {
            return $cityCodes[$city];
        }

        return strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $city) ?: $city, 0, 3));
    };

    $selectedNextStatus = $selectedShipment?->getNextStatus();
    $requiresCourierForNextStep = $selectedShipment !== null
        && $selectedNextStatus === Shipment::STATUS_DIANTAR
        && is_null($selectedShipment->courier_id);

    $defaultStatusLocation = $selectedShipment
        ? ($selectedNextStatus === Shipment::STATUS_DITERIMA || $selectedNextStatus === Shipment::STATUS_DIANTAR
            ? $selectedShipment->recipient_city
            : $selectedShipment->sender_city)
        : 'Surabaya';

    $statusTotalForBar = max(1, $todayShipments);
@endphp

@section('content')
    {{-- DASHBOARD HEADING + DATE SELECTOR --}}
    <div class="kc-ops-header">
        <div>
            <h1 class="kc-ops-title">Semua pengiriman, dalam kendali.</h1>
            <p class="kc-ops-sub">
                Pantau operasional dan pastikan setiap paket bergerak ke tujuan.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="kc-ops-date-select-wrap">
            @if ($rangeDays !== 7)
                <input type="hidden" name="range" value="{{ $rangeDays }}">
            @endif
            @if ($search !== '')
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            @if ($filterStatus !== '')
                <input type="hidden" name="status" value="{{ $filterStatus }}">
            @endif
            @if ($filterPeriod !== 'all')
                <input type="hidden" name="period" value="{{ $filterPeriod }}">
            @endif
            <select
                name="date"
                class="kc-ops-date-select"
                aria-label="Pilih tanggal operasional"
                onchange="this.form.submit()"
            >
                @foreach ($dateOptions as $opt)
                    <option value="{{ $opt['value'] }}" @selected($selectedDate->format('Y-m-d') === $opt['value'])>
                        {{ $opt['label'] }}
                    </option>
                @endforeach
            </select>
            <svg class="kc-ops-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </form>
    </div>

    {{-- SECTION 05 — FOUR OPERATIONAL KPI CARDS --}}
    <section class="kc-ops-kpi-grid" aria-label="Statistik operasional harian">
        <article class="kc-ops-kpi-card">
            <div class="kc-ops-kpi-label">Pengiriman hari ini</div>
            <div class="kc-ops-kpi-value">{{ number_format($todayShipments, 0, ',', '.') }}</div>
            @if ($todayDelta > 0)
                <div class="kc-ops-kpi-trend">&uarr; {{ number_format($todayDelta, 0, ',', '.') }} paket dari kemarin</div>
            @elseif ($todayDelta < 0)
                <div class="kc-ops-kpi-trend kc-ops-kpi-trend--down">&darr; {{ number_format(abs($todayDelta), 0, ',', '.') }} paket dari kemarin</div>
            @else
                <div class="kc-ops-kpi-trend">Sama dengan kemarin</div>
            @endif
        </article>

        <article class="kc-ops-kpi-card">
            <div class="kc-ops-kpi-label">Paket aktif hari ini</div>
            <div class="kc-ops-kpi-value">{{ number_format($todayActiveShipments, 0, ',', '.') }}</div>
            <div class="kc-ops-kpi-meta">Dalam proses pengiriman</div>
        </article>

        <article class="kc-ops-kpi-card">
            <div class="kc-ops-kpi-label">Paket diterima hari ini</div>
            <div class="kc-ops-kpi-value">{{ number_format($todayDeliveredShipments, 0, ',', '.') }}</div>
            <div class="kc-ops-kpi-meta">{{ number_format($todayDeliveredRate, 1, ',', '.') }}% dari pengiriman hari ini</div>
        </article>

        <article class="kc-ops-kpi-card">
            <div class="kc-ops-kpi-label">Pendapatan hari ini</div>
            <div class="kc-ops-kpi-value">Rp{{ number_format($todayRevenue, 0, ',', '.') }}</div>
            <div class="kc-ops-kpi-meta">Total jasa ekspedisi hari ini</div>
        </article>
    </section>

    {{-- SECTION 06 — SHIPPING ANALYTICS & DARK STATUS OVERVIEW --}}
    <section class="kc-ops-analytics-grid" aria-label="Analitik dan ringkasan status pengiriman">
        {{-- LEFT: VOLUME PENGIRIMAN --}}
        <div class="kc-ops-card">
            <div class="kc-ops-card-head">
                <div>
                    <h2 class="kc-ops-card-title">Volume pengiriman</h2>
                    <p class="kc-ops-card-sub">
                        {{ number_format($periodTotalShipments, 0, ',', '.') }} paket &middot; {{ $periodDateRangeLabel }}
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.dashboard') }}" style="position:relative;">
                    <input type="hidden" name="date" value="{{ $selectedDate->format('Y-m-d') }}">
                    @if ($search !== '')
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    @if ($filterStatus !== '')
                        <input type="hidden" name="status" value="{{ $filterStatus }}">
                    @endif
                    @if ($filterPeriod !== 'all')
                        <input type="hidden" name="period" value="{{ $filterPeriod }}">
                    @endif
                    <select
                        name="range"
                        class="kc-ops-range-select"
                        aria-label="Rentang grafik volume"
                        onchange="this.form.submit()"
                    >
                        <option value="7" @selected($rangeDays === 7)>7 hari terakhir</option>
                        <option value="14" @selected($rangeDays === 14)>14 hari terakhir</option>
                    </select>
                    <svg class="kc-ops-chevron" width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </form>
            </div>

            <div class="kc-chart-shell" role="img" aria-label="Grafik batang volume pengiriman harian">
                <div class="kc-chart-y-axis" aria-hidden="true">
                    @foreach ($chartTicks as $tick)
                        <span>{{ $tick }}</span>
                    @endforeach
                </div>

                <div class="kc-chart-plot-wrap">
                    <div class="kc-chart-gridlines" aria-hidden="true">
                        @foreach ($chartTicks as $tick)
                            <div class="kc-chart-gridline"></div>
                        @endforeach
                    </div>

                    <div class="kc-chart-bars">
                        @foreach ($volumeSeries as $bar)
                            @php
                                $heightPct = $chartMax > 0 ? round(($bar['count'] / $chartMax) * 100, 1) : 0;
                                $visualHeight = $bar['count'] > 0 ? max(8, $heightPct) : 3;
                            @endphp
                            <div class="kc-chart-col {{ $bar['is_latest'] ? 'is-latest' : '' }}">
                                <span class="kc-chart-bar-value">{{ $bar['count'] }}</span>
                                <div
                                    class="kc-chart-bar"
                                    style="height: {{ $visualHeight }}%;"
                                    title="{{ $bar['label'] }}: {{ $bar['count'] }} paket"
                                ></div>
                                <span class="kc-chart-col-label">{{ $bar['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: DARK STATUS CARD --}}
        <aside class="kc-ops-dark-card" aria-label="Status pengiriman hari ini">
            <div>
                <h2 class="kc-ops-dark-title">Status pengiriman hari ini</h2>
                <p class="kc-ops-dark-sub">
                    {{ number_format($todayShipments, 0, ',', '.') }} paket di seluruh Jawa Timur
                </p>

                <div class="kc-stacked-bar" aria-hidden="true">
                    @foreach (Shipment::STATUSES as $st)
                        @php
                            $segCount = $todayStatusCounts[$st] ?? 0;
                            $segWidth = $todayShipments > 0 ? round(($segCount / $statusTotalForBar) * 100, 2) : 0;
                        @endphp
                        @if ($segWidth > 0)
                            <div
                                class="kc-stacked-seg {{ $statusSegClasses[$st] }}"
                                style="width: {{ $segWidth }}%;"
                                title="{{ $statusLabels[$st] }}: {{ $segCount }}"
                            ></div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="kc-dark-legend">
                @foreach (Shipment::STATUSES as $st)
                    <div class="kc-dark-legend-row">
                        <span class="kc-dark-legend-left">
                            <span class="kc-dot {{ $statusSegClasses[$st] }}" aria-hidden="true"></span>
                            <span>{{ $statusLabels[$st] }}</span>
                        </span>
                        <span class="kc-dark-legend-val">{{ number_format($todayStatusCounts[$st] ?? 0, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </aside>
    </section>

    {{-- SECTION 07 — MONITORING PENGIRIMAN --}}
    <section class="kc-ops-monitoring" id="monitoring-pengiriman" aria-label="Monitoring pengiriman">
        <div class="kc-ops-monitoring-head">
            <div>
                <h2 class="kc-ops-card-title">Monitoring pengiriman</h2>
                <p class="kc-ops-card-sub">
                    Seluruh pelanggan &middot; Pilih resi untuk validasi dan pembaruan status.
                </p>
            </div>

            <a href="{{ route('admin.reports.export') }}" class="kc-btn-export">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M8 2.5V10.5M8 10.5L5 7.5M8 10.5L11 7.5M2.5 13H13.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Ekspor laporan</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}#monitoring-pengiriman" class="kc-ops-filter-bar">
            <input type="hidden" name="date" value="{{ $selectedDate->format('Y-m-d') }}">
            @if ($rangeDays !== 7)
                <input type="hidden" name="range" value="{{ $rangeDays }}">
            @endif

            <input
                type="search"
                name="search"
                value="{{ $search }}"
                class="kc-ops-search"
                placeholder="Cari nomor resi atau pelanggan..."
                aria-label="Cari nomor resi atau pelanggan"
            >

            <div style="position:relative;">
                <select name="period" class="kc-ops-filter-select" aria-label="Filter periode">
                    <option value="all" @selected($filterPeriod === 'all')>Semua tanggal</option>
                    <option value="today" @selected($filterPeriod === 'today')>Hari ini</option>
                    <option value="7days" @selected($filterPeriod === '7days')>7 hari terakhir</option>
                    <option value="30days" @selected($filterPeriod === '30days')>30 hari terakhir</option>
                </select>
                <svg class="kc-ops-chevron" width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <div style="position:relative;">
                <select name="status" class="kc-ops-filter-select" aria-label="Filter status">
                    <option value="">Semua status</option>
                    @foreach (Shipment::STATUSES as $st)
                        <option value="{{ $st }}" @selected($filterStatus === $st)>
                            {{ $statusLabels[$st] }}
                        </option>
                    @endforeach
                </select>
                <svg class="kc-ops-chevron" width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <button type="submit" class="kc-btn-soft-orange">Terapkan filter</button>
            <a href="{{ route('admin.dashboard') }}" class="kc-reset-link">Reset</a>
        </form>

        <div class="kc-ops-table-wrap">
            <table class="kc-ops-table">
                <thead>
                    <tr>
                        <th>Nomor resi</th>
                        <th>Pelanggan</th>
                        <th>Rute</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Kurir</th>
                        <th>Ongkir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentShipments as $shipment)
                        @php
                            $isSelected = $selectedShipment && $selectedShipment->id === $shipment->id;
                            $selectUrl = route('admin.dashboard', array_filter([
                                'date' => $selectedDate->format('Y-m-d'),
                                'range' => $rangeDays !== 7 ? $rangeDays : null,
                                'search' => $search !== '' ? $search : null,
                                'status' => $filterStatus !== '' ? $filterStatus : null,
                                'period' => $filterPeriod !== 'all' ? $filterPeriod : null,
                                'page' => $recentShipments->currentPage() > 1 ? $recentShipments->currentPage() : null,
                                'selected' => $shipment->id,
                            ])).'#kelola-status';
                        @endphp
                        <tr class="{{ $isSelected ? 'is-selected' : '' }}">
                            <td class="kc-ops-resi">{{ $shipment->tracking_number }}</td>
                            <td>
                                <span style="font-weight:500;">{{ $shipment->sender_name }}</span>
                                <span class="kc-ops-sub-meta">&rarr; {{ $shipment->recipient_name }}</span>
                            </td>
                            <td class="kc-ops-muted" title="{{ $shipment->sender_city }} → {{ $shipment->recipient_city }}">
                                {{ $formatCityCode($shipment->sender_city) }} &rarr; {{ $formatCityCode($shipment->recipient_city) }}
                                <span class="kc-ops-sub-meta">{{ $shipment->recipient_city }}</span>
                            </td>
                            <td class="kc-ops-muted">{{ $shipment->created_at?->locale('id')->translatedFormat('j M') }}</td>
                            <td>
                                <span class="kc-ops-pill kc-ops-pill--{{ strtolower($shipment->status) }}">
                                    {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                                </span>
                            </td>
                            <td class="kc-ops-muted">{{ $shipment->courier?->name ?? 'Belum diatur' }}</td>
                            <td>Rp{{ number_format((float) $shipment->shipping_cost, 0, ',', '.') }}</td>
                            <td>
                                @if ($isSelected)
                                    <a href="{{ route('admin.shipments.show', $shipment) }}" class="kc-ops-action">Terpilih</a>
                                @elseif ($shipment->status === Shipment::STATUS_DIBUAT)
                                    <a href="{{ $selectUrl }}" class="kc-ops-action">Validasi</a>
                                @else
                                    <a href="{{ $selectUrl }}" class="kc-ops-action">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:34px 16px;color:#858A87;">
                                Belum ada data pengiriman terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($recentShipments->total() > 0)
            <div class="kc-ops-table-footer">
                @if ($recentShipments->hasPages())
                    {{ $recentShipments->links('vendor.pagination.kirimcepat') }}
                @else
                    <div class="kc-pagination-bar">
                        <div>
                            Menampilkan {{ $recentShipments->firstItem() ?? 0 }}&ndash;{{ $recentShipments->lastItem() ?? 0 }} dari {{ number_format($recentShipments->total(), 0, ',', '.') }} pengiriman
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- SECTION 08 — KELOLA STATUS PENGIRIMAN & PENUGASAN KURIR --}}
    <section class="kc-ops-bottom-grid" id="kelola-status" aria-label="Kelola status dan penugasan kurir">
        {{-- LEFT: KELOLA STATUS PENGIRIMAN --}}
        <div class="kc-ops-card">
            <div class="kc-ops-card-head">
                <div>
                    <h2 class="kc-ops-card-title">Kelola status pengiriman</h2>
                    @if ($selectedShipment)
                        <p class="kc-ops-card-sub">
                            {{ $selectedShipment->tracking_number }} &middot; {{ $selectedShipment->sender_name }} &rarr; {{ $selectedShipment->recipient_name }} &middot; {{ $selectedShipment->sender_city }} &rarr; {{ $selectedShipment->recipient_city }}
                        </p>
                    @else
                        <p class="kc-ops-card-sub">Pilih resi dari tabel monitoring untuk memperbarui status.</p>
                    @endif
                </div>

                @if ($selectedShipment)
                    <a href="{{ route('admin.shipments.show', $selectedShipment) }}" class="kc-ops-action">
                        Detail lengkap &nearr;
                    </a>
                @endif
            </div>

            @if ($selectedShipment)
                @php
                    $currentRank = Shipment::STATUS_SEQUENCE[$selectedShipment->status] ?? 1;
                @endphp

                <div class="kc-status-pills-row" role="list">
                    @foreach (Shipment::STATUSES as $index => $st)
                        @php
                            $rank = Shipment::STATUS_SEQUENCE[$st];
                            $chipClass = $rank < $currentRank
                                ? 'kc-step-chip--done'
                                : ($rank === $currentRank ? 'kc-step-chip--current' : '');
                        @endphp
                        <span class="kc-step-chip {{ $chipClass }}" role="listitem">
                            @if ($rank < $currentRank)
                                <span aria-hidden="true">&#10003;</span>
                            @endif
                            <span>{{ $statusLabels[$st] }}</span>
                        </span>
                        @if ($index < count(Shipment::STATUSES) - 1)
                            <span class="kc-step-arrow" aria-hidden="true">&rsaquo;</span>
                        @endif
                    @endforeach
                </div>

                @if ($selectedNextStatus)
                    <form
                        method="POST"
                        action="{{ route('admin.shipments.update-status', $selectedShipment) }}"
                        class="kc-status-form-row"
                    >
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="location" value="{{ $defaultStatusLocation }}">
                        <input type="hidden" name="description" value="Status diperbarui menjadi {{ $statusLabels[$selectedNextStatus] }} dari dashboard admin.">

                        <div class="kc-status-form-field">
                            <label for="kcNextStatusSelect" class="kc-ops-field-label">Status berikutnya</label>
                            <div style="position:relative;">
                                <select
                                    id="kcNextStatusSelect"
                                    name="status"
                                    class="kc-ops-select-lg"
                                    @disabled($requiresCourierForNextStep)
                                >
                                    <option value="{{ $selectedNextStatus }}">{{ $statusLabels[$selectedNextStatus] }}</option>
                                </select>
                                <svg class="kc-ops-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="kc-btn-status-submit"
                            @disabled($requiresCourierForNextStep)
                        >
                            <span>Perbarui status</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </form>
                @else
                    <p class="kc-courier-status-line" style="margin-top:18px;">
                        Pengiriman ini sudah selesai diterima oleh penerima.
                    </p>
                @endif

                <p class="kc-ops-note">Hanya bisa maju satu tahap. Status sebelumnya tidak dapat dipilih.</p>
                @if ($requiresCourierForNextStep)
                    <p class="kc-ops-warning">Tugaskan kurir pengantaran sebelum melanjutkan ke Diantar.</p>
                @endif
            @else
                <p class="kc-ops-note">Belum ada pengiriman yang dapat dikelola saat ini.</p>
            @endif
        </div>

        {{-- RIGHT: PENUGASAN KURIR --}}
        <div class="kc-ops-card">
            <h2 class="kc-ops-card-title">Penugasan kurir</h2>

            @if ($selectedShipment)
                @if ($selectedShipment->courier)
                    <p class="kc-courier-status-line">
                        Kurir aktif &middot; {{ $selectedShipment->courier->name }}
                    </p>
                @else
                    <p class="kc-courier-status-line">
                        Resi valid &middot; Menunggu kurir pengantaran
                    </p>
                @endif

                <form
                    method="POST"
                    action="{{ route('admin.shipments.assign-courier', $selectedShipment) }}"
                    style="margin-top:16px;"
                >
                    @csrf
                    @method('PATCH')

                    <label for="kcCourierSelect" class="kc-ops-field-label">
                        Pilih kurir &middot; Area {{ $selectedShipment->recipient_city }}
                    </label>
                    <div style="position:relative;">
                        <select
                            id="kcCourierSelect"
                            name="courier_id"
                            class="kc-ops-select-lg"
                            @disabled($selectedShipment->isDelivered() || $assignableCouriers->isEmpty())
                        >
                            @forelse ($assignableCouriers as $courier)
                                <option
                                    value="{{ $courier->id }}"
                                    data-status="{{ $courier->status }}"
                                    data-today-count="{{ $courier->today_shipments_count }}"
                                    @selected((int) $selectedShipment->courier_id === (int) $courier->id)
                                >
                                    {{ $courier->name }} ({{ $courier->service_area }})
                                </option>
                            @empty
                                <option value="">Belum ada kurir aktif</option>
                            @endforelse
                        </select>
                        <svg class="kc-ops-chevron" width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    @php
                        $activeSelectedCourier = $assignableCouriers->firstWhere('id', $selectedShipment->courier_id)
                            ?? $assignableCouriers->first();
                    @endphp
                    <p class="kc-courier-meta-line" id="kcCourierMetaLine">
                        @if ($activeSelectedCourier)
                            {{ $activeSelectedCourier->status }} &middot; {{ $activeSelectedCourier->today_shipments_count }} paket ditugaskan hari ini
                        @else
                            Tambahkan kurir aktif pada menu Manajemen kurir.
                        @endif
                    </p>

                    <button
                        type="submit"
                        class="kc-btn-assign"
                        @disabled($selectedShipment->isDelivered() || $assignableCouriers->isEmpty())
                    >
                        Simpan penugasan
                    </button>
                </form>

                <p class="kc-ops-note">Perubahan tercatat pada riwayat pengiriman.</p>
            @else
                <p class="kc-ops-note" style="margin-top:12px;">
                    Pilih pengiriman terlebih dahulu untuk menugaskan kurir.
                </p>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
(function () {
    var select = document.getElementById('kcCourierSelect');
    var metaLine = document.getElementById('kcCourierMetaLine');
    if (!select || !metaLine) {
        return;
    }
    select.addEventListener('change', function () {
        var opt = select.options[select.selectedIndex];
        if (!opt || !opt.dataset.status) {
            return;
        }
        metaLine.textContent = opt.dataset.status + ' \u00b7 ' + (opt.dataset.todayCount || 0) + ' paket ditugaskan hari ini';
    });
})();
</script>
@endpush
