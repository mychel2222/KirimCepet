@extends('layouts.admin')

@section('title', 'Edit Kurir — KirimCepat Admin')

@section('breadcrumb')
    / <a href="{{ route('admin.couriers.index') }}">Manajemen kurir</a> / <strong>Edit {{ $courier->name }}</strong>
@endsection

@section('content')
    <div class="kc-page-header">
        <div>
            <a href="{{ route('admin.couriers.index') }}" style="font-size:0.8125rem;font-weight:700;color:#64748B;">
                &larr; Kembali ke daftar kurir
            </a>
            <h1 class="kc-page-title" style="margin-top:0.35rem;">Edit data kurir</h1>
            <p class="kc-page-sub">
                Perbarui informasi kontak, area layanan, dan status ketersediaan {{ $courier->name }}.
            </p>
        </div>
    </div>

    @if ($courier->active_shipments_count > 0)
        <div class="kc-alert kc-alert--danger" style="max-width:680px;">
            Kurir ini sedang menangani <strong>{{ $courier->active_shipments_count }} pengiriman aktif</strong>. Status tidak dapat diubah menjadi <em>Tidak aktif</em> maupun dihapus sebelum pengiriman selesai atau dialihkan ke kurir lain.
        </div>
    @elseif ($courier->shipments_count > 0)
        <div class="kc-card kc-form-card" style="background-color:var(--kc-bg-subtle);">
            <div style="font-size:0.8125rem;color:#334155;">
                Kurir ini memiliki <strong>{{ $courier->shipments_count }} riwayat pengiriman</strong>. Data kurir tidak dapat dihapus agar histori resi tetap utuh; gunakan status <strong>Tidak aktif</strong> jika kurir tidak lagi bertugas.
            </div>
        </div>
    @endif

    <section class="kc-card kc-form-card">
        <form method="POST" action="{{ route('admin.couriers.update', $courier) }}" class="kc-form-stack" style="margin-top:0;">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="kc-label">Nama Lengkap Kurir</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $courier->name) }}"
                    required
                    autofocus
                    class="kc-input"
                >
                @error('name')
                    <p class="kc-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="kc-form-grid kc-form-grid--two">
                <div>
                    <label for="phone" class="kc-label">Nomor Telepon</label>
                    <input
                        id="phone"
                        type="text"
                        name="phone"
                        value="{{ old('phone', $courier->phone) }}"
                        required
                        class="kc-input"
                    >
                    @error('phone')
                        <p class="kc-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="service_area" class="kc-label">Area Layanan</label>
                    <input
                        id="service_area"
                        type="text"
                        name="service_area"
                        value="{{ old('service_area', $courier->service_area) }}"
                        required
                        class="kc-input"
                    >
                    @error('service_area')
                        <p class="kc-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="status" class="kc-label">Status Kurir</label>
                <select id="status" name="status" class="kc-select" required>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption }}" {{ old('status', $courier->status) === $statusOption ? 'selected' : '' }}>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="kc-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;padding-top:0.5rem;">
                <button type="submit" class="kc-btn kc-btn--orange">Simpan perubahan</button>
                <a href="{{ route('admin.couriers.index') }}" class="kc-btn kc-btn--outline">Batal</a>
            </div>
        </form>
    </section>
@endsection
