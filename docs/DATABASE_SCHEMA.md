# Dokumentasi Struktur Database & Relasi — KirimCepat

Dokumen ini menjadi acuan resmi struktur tabel untuk PR berikutnya (Pembuatan Pengiriman Customer, Pelacakan Paket Customer, PR 3 CRUD Kurir, dan PR 4 Laporan Operasional).

---

## 1. Tabel `users` (PR 1)

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | Auto increment |
| `name` | `varchar(255)` | Nama lengkap |
| `email` | `varchar(255)` (UNIQUE) | Email login |
| `role` | `enum('admin', 'customer')` | Default `'customer'` |
| `email_verified_at` | `timestamp` (NULL) | Waktu verifikasi email |
| `password` | `varchar(255)` | Password ter-hash |
| `remember_token` | `varchar(100)` (NULL) | Token remember me |
| `created_at`, `updated_at` | `timestamp` (NULL) | Timestamps Laravel |

---

## 2. Tabel `couriers` (Fondasi PR 2 untuk dipakai PR 3)

Migration: `database/migrations/2026_12_14_000002_create_couriers_table.php`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | Auto increment |
| `name` | `varchar(255)` | Nama lengkap kurir |
| `phone` | `varchar(25)` | Nomor telepon kurir |
| `service_area` | `varchar(255)` | Area layanan (mis. Surabaya, Malang, Jember) — **INDEX** |
| `status` | `varchar(30)` | Default `'Tersedia'`. Nilai standar: `'Tersedia'`, `'Di jalan'`, `'Tidak aktif'` — **INDEX** |
| `created_at`, `updated_at` | `timestamp` (NULL) | Timestamps Laravel |

> **Catatan PR 3:** PR 3 menggunakan tabel `couriers` ini langsung untuk fitur CRUD dan aktivasi/nonaktif kurir tanpa perlu membuat ulang tabel.

---

## 3. Tabel `shipments` (PR 2 & Siap untuk PR Pembuatan Pengiriman Customer)

Migration: `database/migrations/2026_12_14_000003_create_shipments_table.php`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | Auto increment |
| `user_id` | `bigint unsigned` (FK) | `->constrained('users')->cascadeOnDelete()` (Customer pemilik pengiriman) |
| `courier_id` | `bigint unsigned` (FK, NULL) | `->nullable()->constrained('couriers')->nullOnDelete()` (Kurir yang ditugaskan) |
| `tracking_number` | `varchar(255)` (UNIQUE) | Nomor resi unik (helper tersedia: `Shipment::generateTrackingNumber()`) |
| `sender_name` | `varchar(255)` | Nama pengirim |
| `sender_phone` | `varchar(20)` | Nomor telepon pengirim |
| `sender_address` | `text` | Alamat lengkap penjemputan/pengirim |
| `sender_city` | `varchar(255)` | Kota asal pengirim |
| `recipient_name` | `varchar(255)` | Nama penerima |
| `recipient_phone` | `varchar(20)` | Nomor telepon penerima |
| `recipient_address` | `text` | Alamat lengkap penerima |
| `recipient_city` | `varchar(255)` | Kota tujuan penerima |
| `actual_weight` | `decimal(10, 2)` | Berat aktual (kg) |
| `length` | `decimal(10, 2)` | Panjang paket (cm) |
| `width` | `decimal(10, 2)` | Lebar paket (cm) |
| `height` | `decimal(10, 2)` | Tinggi paket (cm) |
| `volumetric_weight` | `decimal(10, 2)` | Berat volumetrik (`Shipment::calculateVolumetric`) |
| `chargeable_weight` | `decimal(10, 2)` | Berat ditagihkan (`Shipment::calculateChargeable`) |
| `service_type` | `varchar(255)` | Nama layanan (`Same Day`, `Next Day`, `Kargo`, dll.) |
| `shipping_cost` | `decimal(12, 2)` | Total ongkos kirim (Rupiah) |
| `status` | `varchar(30)` | Default `'DIBUAT'`. Nilai alur: `DIBUAT`, `DIJEMPUT`, `TRANSIT`, `DIANTAR`, `DITERIMA` — **INDEX** |
| `pickup_schedule` | `datetime` (NULL) | Jadwal penjemputan |
| `estimated_delivery` | `datetime` (NULL) | Estimasi tiba |
| `created_at`, `updated_at` | `timestamp` (NULL) | Timestamps Laravel |

---

## 4. Tabel `shipment_logs` (PR 2)

Migration: `database/migrations/2026_12_14_000004_create_shipment_logs_table.php`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | `bigint unsigned` (PK) | Auto increment |
| `shipment_id` | `bigint unsigned` (FK) | `->constrained('shipments')->cascadeOnDelete()` |
| `status` | `varchar(30)` | Status pada momen log dicatat |
| `location` | `varchar(255)` (NULL) | Lokasi hub/kota saat pembaruan |
| `description` | `text` (NULL) | Catatan operasional atau detail perubahan |
| `updated_by` | `bigint unsigned` (FK, NULL) | `->nullable()->constrained('users')->nullOnDelete()` (Admin yang mengubah) |
| `created_at`, `updated_at` | `timestamp` (NULL) | Waktu perubahan status (`index(['shipment_id', 'created_at'])`) |

---

## 5. Ringkasan Relasi Eloquent

- `User` (`app/Models/User.php`):
  - `hasMany(Shipment::class)` -> `shipments()`
  - `hasMany(ShipmentLog::class, 'updated_by')` -> `shipmentLogs()`
- `Courier` (`app/Models/Courier.php`):
  - `hasMany(Shipment::class)` -> `shipments()`
  - `hasMany(Shipment::class)->where('status', '!=', 'DITERIMA')` -> `activeShipments()`
- `Shipment` (`app/Models/Shipment.php`):
  - `belongsTo(User::class)` -> `user()`
  - `belongsTo(Courier::class)` -> `courier()`
  - `hasMany(ShipmentLog::class)` -> `logs()`
- `ShipmentLog` (`app/Models/ShipmentLog.php`):
  - `belongsTo(Shipment::class)` -> `shipment()`
  - `belongsTo(User::class, 'updated_by')` -> `updater()`
