@extends('layouts.admin')

@section('title', 'Detail ' . $shipment->tracking_number . ' — KirimCepat Admin')

@section('breadcrumb')
    / <a href="{{ route('admin.shipments.index') }}">Semua pengiriman</a> / <strong>{{ $shipment->tracking_number }}</strong>
@endsection

@section('content')
    <div class="kc-page-header">
        <div>
            <a href="{{ route('admin.shipments.index') }}" style="font-size:0.8125rem;font-weight:700;color:#64748B;">
                &larr; Kembali ke daftar pengiriman
            </a>
            <h1 class="kc-page-title" style="margin-top:0.35rem;">Resi {{ $shipment->tracking_number }}</h1>
            <p class="kc-page-sub">
                {{ $shipment->sender_city }} &rarr; {{ $shipment->recipient_city }} &middot; {{ $shipment->service_type }}
            </p>
        </div>

        <span class="kc-badge kc-badge--{{ $shipment->status }}" style="font-size:0.8125rem;padding:0.4rem 0.9rem;">
            {{ $shipment->status }}
        </span>
    </div>

    @if ($errors->any())
        <div class="kc-alert kc-alert--danger" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Progress Status Stepper --}}
    <section class="kc-card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
            <div>
                <h2 class="kc-card-title">Alur Status Pengiriman</h2>
                <p class="kc-card-sub">Perubahan status harus mengikuti urutan tahap pengiriman.</p>
            </div>
            <div style="font-size:0.75rem;color:#64748B;">
                Dibuat {{ $shipment->created_at?->format('d M Y, H:i') }} WIB
            </div>
        </div>

        @php
            $currentRank = \App\Models\Shipment::STATUS_SEQUENCE[$shipment->status] ?? 0;
        @endphp
        <div class="kc-stepper">
            @foreach ($statuses as $stepStatus)
                @php
                    $stepRank = \App\Models\Shipment::STATUS_SEQUENCE[$stepStatus] ?? 0;
                    $stepClass = $stepRank < $currentRank
                        ? 'kc-step-box--done'
                        : ($stepRank === $currentRank ? 'kc-step-box--current' : '');
                @endphp
                <div class="kc-step-box {{ $stepClass }}">
                    @if ($stepRank < $currentRank)
                        &#10003;
                    @endif
                    {{ $stepStatus }}
                </div>
            @endforeach
        </div>
    </section>

    <div class="kc-detail-grid">
        {{-- Left Column: Shipment Details & Status History --}}
        <div style="display:flex;flex-direction:column;gap:1.25rem;">
            <section class="kc-card">
                <h2 class="kc-card-title">Informasi Pengirim &amp; Penerima</h2>

                <div class="kc-info-two-col" style="margin-top:1rem;">
                    <div class="kc-box-panel">
                        <div class="kc-box-eyebrow">Pengirim</div>
                        <div style="font-weight:800;font-size:0.9375rem;">{{ $shipment->sender_name }}</div>
                        <div class="kc-muted-sub">{{ $shipment->sender_phone }}</div>
                        <div style="font-size:0.8125rem;color:#334155;margin-top:0.5rem;line-height:1.5;">
                            {{ $shipment->sender_address }}<br>
                            <strong>{{ $shipment->sender_city }}</strong>
                        </div>
                    </div>

                    <div class="kc-box-panel">
                        <div class="kc-box-eyebrow">Penerima</div>
                        <div style="font-weight:800;font-size:0.9375rem;">{{ $shipment->recipient_name }}</div>
                        <div class="kc-muted-sub">{{ $shipment->recipient_phone }}</div>
                        <div style="font-size:0.8125rem;color:#334155;margin-top:0.5rem;line-height:1.5;">
                            {{ $shipment->recipient_address }}<br>
                            <strong>{{ $shipment->recipient_city }}</strong>
                        </div>
                    </div>
                </div>

                <div class="kc-info-two-col" style="margin-top:1rem;">
                    <div class="kc-box-panel">
                        <div class="kc-box-eyebrow">Detail Paket</div>
                        <div class="kc-kv-list">
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Berat aktual</span>
                                <span class="kc-kv-value">{{ number_format((float) $shipment->actual_weight, 2, ',', '.') }} kg</span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Dimensi (P &times; L &times; T)</span>
                                <span class="kc-kv-value">
                                    {{ number_format((float) $shipment->length, 0) }} &times; {{ number_format((float) $shipment->width, 0) }} &times; {{ number_format((float) $shipment->height, 0) }} cm
                                </span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Berat volumetrik</span>
                                <span class="kc-kv-value">{{ number_format((float) $shipment->volumetric_weight, 2, ',', '.') }} kg</span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Berat ditagihkan</span>
                                <span class="kc-kv-value">{{ number_format((float) $shipment->chargeable_weight, 2, ',', '.') }} kg</span>
                            </div>
                        </div>
                    </div>

                    <div class="kc-box-panel">
                        <div class="kc-box-eyebrow">Layanan &amp; Biaya</div>
                        <div class="kc-kv-list">
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Layanan</span>
                                <span class="kc-kv-value">{{ $shipment->service_type }}</span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Biaya pengiriman</span>
                                <span class="kc-kv-value" style="color:var(--kc-orange);">
                                    Rp{{ number_format((float) $shipment->shipping_cost, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Jadwal jemput</span>
                                <span class="kc-kv-value">{{ $shipment->pickup_schedule?->format('d M Y, H:i') ?? '-' }}</span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Estimasi tiba</span>
                                <span class="kc-kv-value">{{ $shipment->estimated_delivery?->format('d M Y, H:i') ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="kc-card">
                <h2 class="kc-card-title">Riwayat Perubahan Status</h2>
                <p class="kc-card-sub">Catatan lengkap waktu perubahan status dan admin yang memproses.</p>

                <div class="kc-log-list">
                    @forelse ($shipment->logs as $log)
                        <div class="kc-log-item">
                            <span class="kc-log-dot"></span>
                            <div class="kc-log-content">
                                <div class="kc-log-head">
                                    <span class="kc-badge kc-badge--{{ $log->status }}">{{ $log->status }}</span>
                                    <span class="kc-log-time">{{ $log->created_at?->format('d M Y, H:i') }} WIB</span>
                                </div>
                                @if ($log->description)
                                    <p class="kc-log-desc">{{ $log->description }}</p>
                                @endif
                                <div class="kc-log-meta">
                                    Lokasi: <strong>{{ $log->location ?: '-' }}</strong>
                                    @if ($log->updater)
                                        &middot; Diperbarui oleh: <strong>{{ $log->updater->name }}</strong>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="kc-muted-sub" style="margin-top:0.5rem;">Belum ada riwayat perubahan status.</p>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Right Column: Update Status & Assign Courier --}}
        <div style="display:flex;flex-direction:column;gap:1.25rem;">
            <section class="kc-card">
                <h2 class="kc-card-title">Kelola Status Pengiriman</h2>
                <p class="kc-card-sub">
                    Hanya dapat maju satu tahap secara berurutan.
                </p>

                @if ($nextStatus)
                    <form method="POST" action="{{ route('admin.shipments.update-status', $shipment) }}" class="kc-form-stack">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="kc-label">Status Berikutnya</label>
                            <select id="status" name="status" class="kc-select" required>
                                <option value="{{ $nextStatus }}" {{ old('status', $nextStatus) === $nextStatus ? 'selected' : '' }}>
                                    {{ $nextStatus }}
                                </option>
                            </select>
                            @error('status')
                                <p class="kc-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location" class="kc-label">Lokasi Pembaruan</label>
                            <input
                                id="location"
                                type="text"
                                name="location"
                                value="{{ old('location', $shipment->recipient_city) }}"
                                placeholder="Contoh: Hub Surabaya / Malang"
                                required
                                class="kc-input"
                            >
                            @error('location')
                                <p class="kc-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="kc-label">Catatan (opsional)</label>
                            <textarea
                                id="description"
                                name="description"
                                placeholder="Tambahkan catatan operasional bila diperlukan..."
                                class="kc-textarea"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <p class="kc-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($requiresCourierForNextStep)
                            <div class="kc-alert kc-alert--danger" style="margin:0;">
                                Tugaskan kurir terlebih dahulu sebelum memajukan status ke <strong>DIANTAR</strong>.
                            </div>
                        @endif

                        <button type="submit" class="kc-btn kc-btn--orange" {{ $requiresCourierForNextStep ? 'disabled' : '' }}>
                            Perbarui status ke {{ $nextStatus }} &rarr;
                        </button>
                    </form>
                @else
                    <div class="kc-alert kc-alert--success" style="margin-top:1rem;">
                        Paket telah mencapai tahap akhir <strong>DITERIMA</strong>.
                    </div>
                @endif
            </section>

            <section class="kc-card">
                <h2 class="kc-card-title">Penugasan Kurir</h2>
                <p class="kc-card-sub">
                    @if ($shipment->courier)
                        Kurir saat ini: <strong>{{ $shipment->courier->name }}</strong> ({{ $shipment->courier->service_area }})
                    @else
                        Belum ada kurir yang ditugaskan untuk pengiriman ini.
                    @endif
                </p>

                @if ($shipment->courier)
                    <div class="kc-box-panel" style="margin-top:0.875rem;">
                        <div class="kc-kv-list" style="margin-top:0;">
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Nama kurir</span>
                                <span class="kc-kv-value">{{ $shipment->courier->name }}</span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Telepon</span>
                                <span class="kc-kv-value">{{ $shipment->courier->phone }}</span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Area layanan</span>
                                <span class="kc-kv-value">{{ $shipment->courier->service_area }}</span>
                            </div>
                            <div class="kc-kv-row">
                                <span class="kc-kv-label">Status kurir</span>
                                <span class="kc-kv-value">{{ $shipment->courier->status }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if (! $shipment->isDelivered())
                    <form method="POST" action="{{ route('admin.shipments.assign-courier', $shipment) }}" class="kc-form-stack">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="courier_id" class="kc-label">
                                {{ $shipment->courier ? 'Ganti Kurir' : 'Pilih Kurir' }}
                            </label>
                            <select id="courier_id" name="courier_id" class="kc-select" required>
                                <option value="">-- Pilih kurir tersedia --</option>
                                @foreach ($assignableCouriers as $courierOption)
                                    <option
                                        value="{{ $courierOption->id }}"
                                        {{ (int) old('courier_id', $shipment->courier_id) === $courierOption->id ? 'selected' : '' }}
                                    >
                                        {{ $courierOption->name }} &mdash; {{ $courierOption->service_area }} ({{ $courierOption->status }})
                                    </option>
                                @endforeach
                            </select>
                            @error('courier_id')
                                <p class="kc-field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="kc-btn kc-btn--dark">
                            {{ $shipment->courier ? 'Simpan pergantian kurir' : 'Tugaskan kurir' }}
                        </button>
                    </form>
                @else
                    <p class="kc-muted-sub" style="margin-top:0.875rem;">
                        Penugasan kurir dikunci karena paket sudah berstatus DITERIMA.
                    </p>
                @endif
            </section>
        </div>
    </div>
@endsection
