# KirimCepat

Aplikasi web layanan pengiriman paket untuk membantu UMKM dan penjual online mengelola pengiriman, mengecek informasi ongkos kirim, serta melacak status paket secara terstruktur.

---

## A. Gambaran Umum Proyek (Project Overview)

**KirimCepat** adalah aplikasi web ekspedisi dan manajemen pengiriman paket berbasis Laravel. Aplikasi ini dirancang untuk memudahkan UMKM, penjual online, dan pelanggan individu dalam membuat pesanan pengiriman, memantau estimasi tarif pengiriman, serta melacak perjalanan paket menggunakan nomor resi, sementara tim operasional Admin mengelola data pengiriman, penugasan kurir, pembaruan status, dan pelaporan operasional dalam satu sistem terpusat.

---

## B. Fitur Utama (Main Features)

Fitur berikut diimplementasikan sesuai kode yang tersedia di repository:

- **Landing Page, Cek Ongkir & Lacak Resi Cepat (`/`, `/cek-resi`)**  
  Menampilkan informasi layanan pengiriman (`Same Day`, `Next Day`, `Kargo`), kalkulator estimasi ongkos kirim antarkota Jawa Timur, serta pencarian status resi cepat.
- **Pelacakan Paket Publik (`/lacak`, `/lacak/cari`)**  
  Halaman pelacakan paket berdasarkan nomor resi beserta detail pengiriman dan riwayat log perjalanan paket.
- **Registrasi & Login Customer (`/register`, `/login`)**  
  Pendaftaran akun pelanggan baru dan autentikasi menuju area Customer.
- **Login Admin (`/admin/login`)**  
  Halaman masuk khusus administrator dengan proteksi middleware berbasis peran (`role:admin`).
- **Dashboard Customer (`/customer/dashboard`)**  
  Ringkasan statistik pengiriman milik pelanggan, daftar riwayat pengiriman, serta pembuatan pengiriman cepat langsung dari dashboard.
- **Pembuatan Pengiriman oleh Customer (`/customer/pengiriman/buat`)**  
  Formulir pembuatan pengiriman dengan perhitungan otomatis berat volumetrik (`(panjang × lebar × tinggi) / 6000`), berat tertagih (*chargeable weight*), pilihan layanan (`Reguler`, `Express`, `Same Day`), nomor resi unik (`KCYYYYMMDDxxxxxx`), serta pencatatan log status awal.
- **Dashboard Admin (`/admin/dashboard`)**  
  Ringkasan statistik operasional pengiriman untuk memantau beban kerja harian dan progres pengiriman.
- **Manajemen Data Pengiriman Admin (`/admin/shipments`)**  
  Melihat daftar dan detail pengiriman, menugaskan kurir ke pengiriman, serta memperbarui status pengiriman secara berurutan dengan catatan riwayat status (`ShipmentLog`).
- **Manajemen Data Kurir Admin (`/admin/couriers`)**  
  Pengelolaan data kurir (tambah, ubah, hapus) serta pembaruan status ketersediaan kurir (`Tersedia`, `Di Jalan`, `Tidak Aktif`).
- **Laporan, Statistik & Ekspor CSV Admin (`/admin/reports`, `/admin/reports/export`)**  
  Rekap operasional, statistik pendapatan dan status pengiriman berdasarkan filter periode tanggal, serta ekspor laporan pengiriman ke format `.csv`.

---

## C. Peran Pengguna (User Roles)

Sistem autentikasi hanya memiliki **dua peran pengguna**:

| Peran (`role`) | Akses Masuk | Hak Akses & Tanggung Jawab |
| --- | --- | --- |
| **Admin** (`admin`) | `/admin/login` | Mengakses dashboard admin, mengelola data pengiriman, menugaskan kurir, memperbarui status pengiriman, mengelola data kurir, melihat laporan statistik, serta mengekspor laporan CSV. |
| **Customer** (`customer`) | `/login` & `/register` | Mendaftar akun baru, masuk ke dashboard pelanggan, membuat pesanan pengiriman baru, dan memantau riwayat serta status pengiriman miliknya. |

> **Catatan:** Tidak ada role login khusus untuk kurir. Data kurir dikelola oleh Admin untuk kebutuhan penugasan pengiriman.

---

## D. Teknologi yang Digunakan (Technology Stack)

| Kategori | Teknologi |
| --- | --- |
| **Bahasa & Framework Backend** | PHP `^8.3`, Laravel Framework `^13.0` |
| **Database** | MySQL `8.0` (utama / Docker), SQLite `:memory:` (konfigurasi pengujian PHPUnit) |
| **Frontend & Templating** | Blade Template, HTML, CSS, JavaScript, Tailwind CSS `^4.0` (`@tailwindcss/vite`) |
| **Asset Bundler** | Vite `^7.0.7`, Laravel Vite Plugin `^2.0.0` |
| **Containerization** | Docker & Docker Compose (`Dockerfile`, `compose.yaml`) |
| **Pengujian & Code Quality** | PHPUnit `^12.5.12`, Laravel Pint `^1.27`, Mockery |

---

## E. Persyaratan Sistem (Project Requirements)

Pastikan perangkat Anda memenuhi kebutuhan berikut sebelum menjalankan aplikasi secara lokal:

- **PHP** `>= 8.3` (dengan ekstensi `pdo_mysql`, `zip`, `gd`, `mbstring`, `openssl`, `tokenizer`, `xml`)
- **Composer**
- **Node.js** dan **npm**
- **MySQL** (misalnya MySQL `8.0`)
- **Docker** dan **Docker Compose** *(opsional, jika ingin menjalankan aplikasi menggunakan container)*

---

## F. Panduan Instalasi (Installation Guide)

### Instalasi Lokal (Tanpa Docker)

1. **Clone repository:**

   ```bash
   git clone https://github.com/mychel2222/KirimCepet.git
   ```

2. **Masuk ke folder project:**

   ```bash
   cd KirimCepet
   ```

3. **Install dependency Composer:**

   ```bash
   composer install
   ```

4. **Salin `.env.example` menjadi `.env`:**

   ```bash
   cp .env.example .env
   ```

   *(Di PowerShell Windows, gunakan `Copy-Item .env.example .env`)*

5. **Atur konfigurasi database di file `.env`:**

   Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan server MySQL lokal Anda (lihat bagian [Konfigurasi Environment](#g-konfigurasi-environment-environment-configuration)).

6. **Generate application key:**

   ```bash
   php artisan key:generate
   ```

7. **Jalankan migration dan seeder:**

   ```bash
   php artisan migrate --seed
   ```

   *(Gunakan `php artisan migrate` saja jika hanya ingin membuat struktur tabel tanpa data contoh.)*

8. **Install dependency npm:**

   ```bash
   npm install
   ```

9. **Jalankan Vite:**

   Untuk mode pengembangan:

   ```bash
   npm run dev
   ```

   Atau untuk build aset statis:

   ```bash
   npm run build
   ```

10. **Jalankan Laravel development server:**

    ```bash
    php artisan serve
    ```

    Atau jalankan server, queue listener, log, dan Vite secara bersamaan menggunakan script Composer:

    ```bash
    composer dev
    ```

### Opsi Instalasi Menggunakan Docker Compose

Repository ini menyediakan `Dockerfile` dan `compose.yaml` (berisi service `app` dan `db` MySQL 8.0):

```bash
docker compose up --build -d
```

Container `app` secara otomatis menyalin `.env.example` ke `.env` (jika belum ada), menjalankan `php artisan key:generate --force`, `php artisan migrate --force`, dan menjalankan server pada port `8000`. Jika ingin mengisi data contoh ke container, jalankan:

```bash
docker compose exec app php artisan db:seed
```

---

## G. Konfigurasi Environment (Environment Configuration)

File `.env.example` sudah menyediakan konfigurasi dasar aplikasi (`APP_NAME=KirimCepat`, `APP_URL=http://localhost:8000`, `APP_LOCALE=id`).

Secara default, `.env.example` menggunakan konfigurasi database **Docker** (`DB_HOST=db` sesuai nama service MySQL pada `compose.yaml`). Jika Anda menjalankan aplikasi menggunakan **MySQL lokal** (bukan Docker), ubah pengaturan database di `.env` menjadi:

```env
APP_NAME=KirimCepat
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kirimcepet
DB_USERNAME=root
DB_PASSWORD=<password_mysql_lokal_anda>
```

> **Penting:** Jangan menyimpan atau mempublikasikan password, `APP_KEY`, atau kredensial asli ke repository. Gunakan nilai placeholder dan pastikan file `.env` tidak ikut ter-commit. Apabila menggunakan `AdminSeeder`, Anda juga dapat menetapkan variabel opsional `ADMIN_INITIAL_PASSWORD=<password_admin_awal>` di `.env` sebelum menjalankan seeder.

---

## H. Akses Aplikasi (Application Access)

Setelah server berjalan (`php artisan serve` atau Docker Compose pada port `8000`), aplikasi dapat diakses melalui alamat lokal berikut:

| Halaman | URL Lokal |
| --- | --- |
| **Landing Page & Cek Ongkir** | `http://localhost:8000` |
| **Pelacakan Paket Publik** | `http://localhost:8000/lacak` |
| **Login Customer** | `http://localhost:8000/login` |
| **Registrasi Customer** | `http://localhost:8000/register` |
| **Login Admin** | `http://localhost:8000/admin/login` |

*(Jika menggunakan `php artisan serve` dengan port bawaan, server berjalan pada `http://127.0.0.1:8000` / `http://localhost:8000`.)*

---

## I. Alur Status Pengiriman (Shipment Status)

Setiap pengiriman pada model `Shipment` mengikuti urutan status bertahap (`Shipment::STATUS_SEQUENCE`). Admin hanya dapat memindahkan status ke tahap berikutnya secara berurutan, dan setiap perubahan otomatis tercatat ke tabel riwayat `shipment_logs`:

| Urutan | Status | Keterangan |
| --- | --- | --- |
| `1` | `DIBUAT` | Pengiriman baru dibuat oleh Customer dan menunggu proses penjemputan. |
| `2` | `DIJEMPUT` | Paket telah dijemput oleh kurir dari alamat pengirim. |
| `3` | `TRANSIT` | Paket sedang berada dalam proses sortir atau pengiriman antarkota. |
| `4` | `DIANTAR` | Paket sedang dalam pengantaran oleh kurir menuju alamat penerima. |
| `5` | `DITERIMA` | Paket telah diterima oleh penerima (status akhir pengiriman). |

---

## J. Pengujian (Testing)

Konfigurasi pengujian di `phpunit.xml` menggunakan database SQLite in-memory (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`), sehingga pengujian berjalan terisolasi tanpa memengaruhi database MySQL lokal.

Jalankan seluruh test suite menggunakan perintah:

```bash
php artisan test
```

Atau melalui script Composer (membersihkan cache konfigurasi terlebih dahulu lalu menjalankan test):

```bash
composer test
```

---

## K. Repository

- **GitHub:** [https://github.com/mychel2222/KirimCepet.git](https://github.com/mychel2222/KirimCepet.git)
