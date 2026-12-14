@extends('layouts.admin')

@section('title', 'Tambah Kurir — KirimCepat Admin')

@section('breadcrumb')
    / <a href="{{ route('admin.couriers.index') }}">Manajemen kurir</a> / <strong>Tambah kurir</strong>
@endsection

@section('content')
    <div class="kc-page-header">
        <div>
            <a href="{{ route('admin.couriers.index') }}" style="font-size:0.8125rem;font-weight:700;color:#64748B;">
                &larr; Kembali ke daftar kurir
            </a>
            <h1 class="kc-page-title" style="margin-top:0.35rem;">Tambah kurir baru</h1>
            <p class="kc-page-sub">
                Tambahkan kurir operasional ke daftar armada tanpa membuat akun login aplikasi.
            </p>
        </div>
    </div>

    <section class="kc-card kc-form-card">
        <form method="POST" action="{{ route('admin.couriers.store') }}" class="kc-form-stack" style="margin-top:0;">
            @csrf

            <div>
                <label for="name" class="kc-label">Nama Lengkap Kurir</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Budi Santoso"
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
                        value="{{ old('phone') }}"
                        placeholder="0812xxxxxxxx"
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
                        value="{{ old('service_area') }}"
                        placeholder="Contoh: Surabaya, Malang, Sidoarjo"
                        required
                        class="kc-input"
                    >
                    @error('service_area')
                        <p class="kc-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="status" class="kc-label">Status Awal</label>
                <select id="status" name="status" class="kc-select" required>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ $statusOption }}" {{ old('status', \App\Models\Courier::STATUS_TERSEDIA) === $statusOption ? 'selected' : '' }}>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="kc-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;padding-top:0.5rem;">
                <button type="submit" class="kc-btn kc-btn--orange">Simpan kurir</button>
                <a href="{{ route('admin.couriers.index') }}" class="kc-btn kc-btn--outline">Batal</a>
            </div>
        </form>
    </section>
@endsection
