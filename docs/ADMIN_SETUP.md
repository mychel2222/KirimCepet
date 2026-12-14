# Panduan Akun Administrator Awal — KirimCepat

Dokumen ini menjelaskan akun administrator awal yang dibuat oleh `AdminSeeder` untuk lingkungan pengembangan lokal serta cara mengganti kata sandinya dengan aman.

## Kredensial Awal (Lokal / Development)

Jalankan migration dan seeder:

```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

Akun administrator awal yang dibuat:

- **URL Login Admin:** `/admin/login` (atau `/login`)
- **Nama:** `Admin Operasional`
- **Email:** `admin@kirimcepat.id`
- **Password awal default:** `Admin@KirimCepat2026`
- **Role:** `admin`

> **Catatan Keamanan:** Anda dapat menentukan kata sandi awal berbeda sebelum menjalankan seeder dengan menambahkan `ADMIN_INITIAL_PASSWORD` pada file `.env` lokal Anda (jangan pernah mengunggah `.env` atau kata sandi produksi ke GitHub).

## Wajib Mengganti Password Setelah Login Pertama

Segera ganti kata sandi administrator awal setelah login pertama, terutama sebelum deployment ke lingkungan staging/produksi.

### Opsi 1: Melalui Laravel Tinker (Aman & Langsung Ter-hash)

```bash
php artisan tinker
```

Lalu jalankan di dalam Tinker:

```php
$admin = \App\Models\User::where('email', 'admin@kirimcepat.id')->firstOrFail();
$admin->password = \Illuminate\Support\Facades\Hash::make('GantiDenganPasswordBaruYangKuat!');
$admin->save();
```

### Opsi 2: Menggunakan Variabel Environment Saat Seeding Baru

Pada instalasi database baru, atur `ADMIN_INITIAL_PASSWORD` di `.env` sebelum menjalankan `php artisan db:seed`.

