@extends('layouts.admin')

@section('title', 'Semua Pengiriman — KirimCepat Admin')

@section('breadcrumb')
    / <strong>Semua pengiriman</strong>
@endsection

@section('content')
    <div class="kc-page-header">
        <div>
            <h1 class="kc-page-title">Semua pengiriman</h1>
            <p class="kc-page-sub">
                Pantau seluruh data pengiriman, cari nomor resi, perbarui status paket, dan atur penugasan kurir.
            </p>
        </div>
    </div>

    <section class="kc-card">
        <form method="GET" action="{{ route('admin.shipments.index') }}" class="kc-filter-grid">
            <div>
                <label for="search" class="kc-label">Cari Pengiriman</label>
                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nomor resi, nama pengirim, atau nama penerima..."
                    class="kc-input"
                >
            </div>

            <div>
                <label for="status" class="kc-label">Status Pengiriman</label>
                <select id="status" name="status" class="kc-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption }}" {{ $selectedStatus === $statusOption ? 'selected' : '' }}>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex;gap:0.5rem;align-items:center;">
                <button type="submit" class="kc-btn kc-btn--dark">Terapkan filter</button>
                @if ($search !== '' || $selectedStatus !== '')
                    <a href="{{ route('admin.shipments.index') }}" class="kc-btn kc-btn--outline">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section class="kc-table-card">
        <div class="kc-table-wrap">
            <table class="kc-table">
                <thead>
                <tr>
                    <th>Nomor Resi</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Tanggal</th>
                    <th>Layanan</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Kurir</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($shipments as $shipment)
                    <tr>
                        <td class="kc-resi">{{ $shipment->tracking_number }}</td>
                        <td>
                            <div style="font-weight:700;">{{ $shipment->sender_name }}</div>
                            <div class="kc-muted-sub">{{ $shipment->sender_city }}</div>
                        </td>
                        <td>
                            <div style="font-weight:700;">{{ $shipment->recipient_name }}</div>
                            <div class="kc-muted-sub">{{ $shipment->recipient_city }}</div>
                        </td>
                        <td>
                            <div>{{ $shipment->created_at?->format('d M Y') }}</div>
                            <div class="kc-muted-sub">{{ $shipment->created_at?->format('H:i') }} WIB</div>
                        </td>
                        <td>
                            <div style="font-weight:700;">{{ $shipment->service_type }}</div>
                            <div class="kc-muted-sub">{{ number_format((float) $shipment->chargeable_weight, 0, ',', '.') }} kg</div>
                        </td>
                        <td style="font-weight:700;white-space:nowrap;">
                            Rp{{ number_format((float) $shipment->shipping_cost, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="kc-badge kc-badge--{{ $shipment->status }}">{{ $shipment->status }}</span>
                        </td>
                        <td>
                            @if ($shipment->courier)
                                <div style="font-weight:700;">{{ $shipment->courier->name }}</div>
                                <div class="kc-muted-sub">{{ $shipment->courier->service_area }}</div>
                            @else
                                <span style="color:#94A3B8;font-style:italic;">Belum diatur</span>
                            @endif
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a href="{{ route('admin.shipments.show', $shipment) }}" class="kc-detail-link">
                                Detail &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:2.5rem 1rem;color:#64748B;">
                            Belum ada data pengiriman yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $shipments->links('vendor.pagination.kirimcepat') }}
    </section>
@endsection
