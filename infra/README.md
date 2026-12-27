# Dokumentasi Infrastructure as Code (IaC) KirimCepat

## 1. Gambaran Umum

Dokumentasi ini menjelaskan infrastruktur cloud KirimCepat yang menggunakan Microsoft Azure. Bagian IaC dikerjakan menggunakan Azure Bicep untuk mendokumentasikan resource yang telah tersedia pada Resource Group `rg-k13-kirimcepat`.

Implementasi Bicep pada tahap ini menggunakan deklarasi `existing`, sehingga berfungsi sebagai referensi terhadap resource yang sudah ada dan bukan untuk membuat atau memperbarui resource Azure.

## 2. Inventaris Infrastruktur Azure

Resource Group yang digunakan:

| Komponen | Informasi |
|---|---|
| Resource Group | `rg-k13-kirimcepat` |
| Region | Indonesia Central |
| App Service Plan | `ASP-rgk13kirimcepat-8279` |
| App Service | `app-k13-kirimcepat` |
| MySQL Flexible Server | `dbk13-kirimcepat` |
| Database | `kirimcepet` |

### 2.1 App Service Plan

- Nama: `ASP-rgk13kirimcepat-8279`
- Jenis resource: `Microsoft.Web/serverFarms`
- Sistem operasi: Linux
- SKU: B1
- Tier: Basic

### 2.2 App Service

- Nama: `app-k13-kirimcepat`
- Jenis resource: `Microsoft.Web/sites`
- Status saat pemeriksaan: Running
- HTTPS Only: True
- Container image: `jonathanrionaldo/kirimcepet:latest`
- Target port: 8000

### 2.3 MySQL Flexible Server

- Nama: `dbk13-kirimcepat`
- Jenis resource: `Microsoft.DBforMySQL/flexibleServers`
- Versi MySQL: 8.4
- SKU: `Standard_D4ads_v5`
- Storage: 64 GB
- Database aplikasi: `kirimcepet`
- Username administrator: `kirimadmin`

Password database tidak dicantumkan dalam dokumentasi maupun file Bicep.

## 3. Implementasi Bicep

File IaC disimpan dalam folder `infra`:

- `main.bicep`: mendefinisikan target subscription, Resource Group, dan pemanggilan module.
- `resources.bicep`: mendeklarasikan resource Azure yang sudah tersedia menggunakan keyword `existing`.

Resource yang direferensikan meliputi:

1. App Service Plan.
2. App Service.
3. Docker Container.
4. MySQL Flexible Server.
5. Database MySQL.
6. Firewall Rule MySQL.

Deklarasi `existing` digunakan agar template tidak membuat resource baru atau mengubah konfigurasi resource yang sedang digunakan kelompok.

## 4. Keamanan dan Operasional

Beberapa hal yang perlu diperhatikan dalam pengelolaan infrastruktur:

- Kredensial dan password tidak boleh disimpan dalam repository.
- File `.env` yang berisi kredensial asli tidak boleh ikut di-commit.
- Pengaturan akses firewall database perlu ditinjau bersama tim.
- Terdapat aturan firewall untuk akses layanan Azure dengan rentang `0.0.0.0` sampai `0.0.0.0`.
- Terdapat aturan firewall untuk alamat IP klien tertentu. Aturan tersebut perlu dievaluasi dan dihapus apabila sudah tidak diperlukan, dengan persetujuan tim.
- Perubahan konfigurasi database dan App Service harus dikoordinasikan dengan anggota tim yang menangani aplikasi.

Catatan konfigurasi seperti `APP_DEBUG`, `require_secure_transport`, dan pengaturan sertifikat SSL perlu dikonfirmasi kembali kepada tim sebelum dicantumkan sebagai konfigurasi aktif.

## 5. Validasi Infrastructure as Code

Validasi dilakukan menggunakan Azure CLI.

### 5.1 Build Bicep

Perintah:

```powershell
az bicep build --file .\infra\main.bicep
```

Hasil: proses build berhasil tanpa menampilkan pesan error.

### 5.2 What-If Deployment

Perintah:

```powershell
az deployment group what-if --resource-group rg-k13-kirimcepat --template-file .\infra\resources.bicep
```

Hasil pemeriksaan menunjukkan tiga resource dengan perubahan berstatus `Ignore`.

Status tersebut sesuai dengan penggunaan deklarasi `existing`, karena resource hanya direferensikan dan tidak diajukan untuk dibuat atau diperbarui.

## 6. Batasan Implementasi

Pada tahap ini, Bicep digunakan untuk mendokumentasikan dan mereferensikan infrastruktur Azure yang telah tersedia.

Template ini bukan template provisioning untuk membangun ulang seluruh infrastruktur dari awal. Tidak dilakukan deployment atau perubahan terhadap resource aktif.

## 7. Kesimpulan

Penerapan IaC pada proyek KirimCepat dilakukan menggunakan Azure Bicep untuk mendokumentasikan resource cloud yang telah tersedia. Proses build dan pemeriksaan What-If telah dilakukan sebagai validasi template. Pengelolaan perubahan infrastruktur tetap memerlukan koordinasi dengan tim agar tidak mengganggu layanan yang sedang berjalan.
