@extends('layouts.admin')

@section('title', 'Manajemen Kurir — KirimCepat Admin')

@section('breadcrumb')
    / <strong>Manajemen kurir</strong>
@endsection

@section('content')
    <div class="kc-page-header">
        <div>
            <h1 class="kc-page-title">Manajemen kurir</h1>
            <p class="kc-page-sub">
                Kelola data kurir operasional, area layanan, dan status ketersediaan di Jawa Timur.
            </p>
        </div>

        <a href="{{ route('admin.couriers.create') }}" class="kc-btn kc-btn--orange">
            <span>+ Tambah Kurir</span>
        </a>
    </div>

    <section class="kc-card">
        <form method="GET" action="{{ route('admin.couriers.index') }}" class="kc-filter-grid">
            <div>
                <label for="search" class="kc-label">Cari Kurir</label>
                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama kurir, nomor telepon, atau area layanan..."
                    class="kc-input"
                >
            </div>

            <div>
                <label for="status" class="kc-label">Status Kurir</label>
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
                    <a href="{{ route('admin.couriers.index') }}" class="kc-btn kc-btn--outline">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section class="kc-table-card">
        <div class="kc-table-wrap">
            <table class="kc-table">
                <thead>
                <tr>
                    <th>Nama Kurir</th>
                    <th>Nomor Telepon</th>
                    <th>Area Layanan</th>
                    <th>Beban Pengiriman</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($couriers as $courier)
                    @php
                        $badgeClass = match ($courier->status) {
                            \App\Models\Courier::STATUS_TERSEDIA => 'kc-courier-badge--tersedia',
                            \App\Models\Courier::STATUS_DI_JALAN => 'kc-courier-badge--dijalan',
                            default => 'kc-courier-badge--nonaktif',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight:700;">{{ $courier->name }}</div>
                        </td>
                        <td class="kc-resi">{{ $courier->phone }}</td>
                        <td style="font-weight:600;">{{ $courier->service_area }}</td>
                        <td>
                            <div style="font-weight:700;">{{ $courier->active_shipments_count }} paket aktif</div>
                            <div class="kc-muted-sub">Total riwayat: {{ $courier->shipments_count }}</div>
                        </td>
                        <td>
                            <span class="kc-badge {{ $badgeClass }}">{{ $courier->status }}</span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.couriers.update-status', $courier) }}" style="display:inline-flex;gap:0.4rem;align-items:center;">
                                @csrf
                                @method('PATCH')
                                <select name="status" aria-label="Status untuk {{ $courier->name }}" class="kc-select kc-select--compact">
                                    @foreach ($statuses as $statusOption)
                                        <option value="{{ $statusOption }}" {{ $courier->status === $statusOption ? 'selected' : '' }}>
                                            {{ $statusOption }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="kc-btn kc-btn--outline kc-btn--sm">Simpan</button>
                            </form>
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <div class="kc-inline-actions">
                                <a href="{{ route('admin.couriers.edit', $courier) }}" class="kc-btn kc-btn--outline kc-btn--sm">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.couriers.destroy', $courier) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus kurir {{ addslashes($courier->name) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="kc-btn kc-btn--danger-outline kc-btn--sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:2.5rem 1rem;color:#64748B;">
                            Belum ada data kurir yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $couriers->links('vendor.pagination.kirimcepat') }}
    </section>
@endsection
