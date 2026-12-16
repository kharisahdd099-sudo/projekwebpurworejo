<div align="center">
  <img src="public/images/logo.png" alt="Logo Purworejo Smart City" width="110">

  # Purworejo Smart City

  **Web Dashboard & Webpromotor — Purworejo Dalam Monitor**

  Aplikasi Laravel terpadu untuk CMS internal Pemerintah Kabupaten Purworejo dan dashboard modul Webpromotor dalam satu project, satu autentikasi, dan satu database.

  ![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)
  ![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?logo=php&logoColor=white)
  ![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
  ![Frontend](https://img.shields.io/badge/Frontend-Blade%20%2B%20CDN-0F172A)
</div>

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Prasyarat](#prasyarat)
- [Instalasi](#instalasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Akun Demo](#akun-demo)
- [Route Utama](#route-utama)
- [Alur Konten](#alur-konten)
- [Struktur Proyek](#struktur-proyek)
- [API](#api)
- [Catatan Sebelum Deploy Produksi](#catatan-sebelum-deploy-produksi)
- [Dokumentasi](#dokumentasi)

## Fitur

**Autentikasi dan akses**
- Login terpadu untuk role `admin` dan `pegawai` menggunakan tabel `penggunas`.
- Pembatasan CRUD hanya untuk role `admin` melalui middleware `AdminOnly`.
- Akun berstatus `Inactive` ditolak saat login.

**CMS**
- Manajemen pengguna, admin, kategori, subkategori, konten, konten data, promotor, dan detail promotor.
- Struktur konten berjenjang: kategori → subkategori → konten → konten data.
- Tipe konten data: `Datatable`, `Frame`, `Chart Bar`, `Chart Line`, dan `Chart Pie`.
- Tombol **View** membuka target dashboard promotor di tab baru; **Preview** menambah `hit` lalu redirect ke target yang sama.
- Proxy JSON untuk endpoint eksternal: `/kontendata/fetch-api/{id}` dan `/promotor/fetch-api/{detail}`.

**Webpromotor**
- 13 halaman modul di bawah prefix `/promotor`: dashboard, barang dan jasa, keuangan, statistik, pengaduan, perijinan, surat elektronik, JDIHN, kepegawaian, kependudukan, PPDB, harga komoditas, dan realisasi anggaran.
- Route publik `/promotor/embed/dashboard` untuk kebutuhan embed tanpa login.
- Dashboard responsif untuk desktop, tablet, dan mobile.

**Data dan integrasi**
- REST API `GET /api/konten` dan `GET /api/promotor` untuk data berstatus `Active`.
- Seeder data dummy lengkap untuk pengujian alur kerja.

## Teknologi

| Komponen | Keterangan |
|---|---|
| Backend | Laravel 13.17, PHP 8.4+ |
| Database | MySQL 8.4 |
| Autentikasi API | Laravel Sanctum |
| Frontend | Blade, CSS inline, CDN Font Awesome, Google Fonts, Chart.js |
| Build asset | Tidak membutuhkan `npm install` atau `npm run build` untuk halaman yang ada saat ini |

## Prasyarat

- PHP **8.4.1+** (disarankan 8.4.28) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `intl`, `zip`, `sqlite3`, dan `mysqli`
- Composer 2
- MySQL 8.4 (misalnya dari Laragon)
- Git

> `composer.json` menulis `php: ^8.3`, tetapi `composer.lock` saat ini membutuhkan PHP minimal **8.4.1** karena dependency Symfony 8.2.

## Instalasi

1. Clone repository dan masuk ke folder project.

   ```bash
   git clone https://github.com/kharisahdd099-sudo/webdashboard-purworejo.git
   cd webdashboard-purworejo
   ```

2. Install dependency PHP.

   ```bash
   composer install
   ```

3. Salin `.env` dan generate application key.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database MySQL.

   ```sql
   CREATE DATABASE webdashboard_purworejo
       CHARACTER SET utf8mb4
       COLLATE utf8mb4_unicode_ci;
   ```

5. Atur `.env`:

   ```env
   APP_NAME="Purworejo Smart City"
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=webdashboard_purworejo
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migrasi dan isi data dummy.

   ```bash
   php artisan migrate:fresh --seed
   ```

   Gunakan `php artisan migrate --seed` jika database sudah berisi data dan tidak ingin di-reset.

7. Buat symlink storage untuk file upload icon.

   ```bash
   php artisan storage:link
   ```

## Menjalankan Aplikasi

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`.

Jika PHP default masih 8.3, gunakan binary PHP 8.4 secara eksplisit. Contoh di Laragon Windows:

```powershell
C:\laragon\bin\php\php-8.4.28-Win32-vs17-x64\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Perintah pengembangan yang sering dipakai:

```bash
php artisan optimize:clear   # clear config, route, view, dan cache
php artisan route:list       # melihat seluruh route terdaftar
```

## Akun Demo

Data berikut dibuat oleh `DatabaseSeeder`. Pilih role yang sesuai pada form login.

| Username | Password | Role | Aplikasi | Status |
|---|---|---|---|---|
| `admin` | `admin123` | admin | Dashboard | Active |
| `dash` | `password123` | pegawai | Dashboard | Active |
| `userpromotor` | `password123` | pegawai | User Promotor | Active |
| `dash_setwan` | `password123` | pegawai | Setwan | Active |
| `opd_pendidikan` | `password123` | pegawai | User Promotor | Active |
| `nonaktif` | `password123` | pegawai | Dashboard | Inactive |

- Role `admin` diarahkan ke `/admin`.
- Role `pegawai` diarahkan ke `/dashboard`.
- Role yang tidak sesuai dengan akun akan ditolak.

## Route Utama

| Method | Path | Akses | Keterangan |
|---|---|---|---|
| GET/POST | `/login` | Publik | Login dengan username, password, dan role |
| GET/POST | `/register` | Publik | Registrasi akun pegawai |
| GET | `/dashboard` | Login | Dashboard pegawai |
| GET | `/admin` | Login | Dashboard admin |
| GET | `/konten` | Login | Daftar konten |
| GET | `/konten/{id}/preview` | Publik | Increment `hit` lalu redirect ke target |
| GET | `/promotor` | Login | Daftar promotor di CMS |
| GET | `/promotor/dashboard` | Login | Dashboard Webpromotor |
| GET | `/promotor/embed/dashboard` | Publik | Dashboard Webpromotor untuk embed |
| GET | `/api/konten` | Publik | Konten aktif beserta `konten_datas` aktif |
| GET | `/api/promotor` | Publik | Promotor aktif beserta detailnya |

Daftar route lengkap dan matriks hak akses ada di [DOKUMENTASI.md](DOKUMENTASI.md).

## Alur Konten

1. Admin membuat **kategori**, lalu **subkategori** di dalam kategori tersebut.
2. Admin membuat **konten** dan mengisi `deskripsi` dengan URL atau path tujuan dashboard promotor, misalnya `/promotor/keuangan`.
3. Admin dapat menambahkan **konten data** pada konten dengan tipe `Datatable`, `Frame`, `Chart Bar`, `Chart Line`, atau `Chart Pie`.
4. Tombol **View** pada daftar konten membuka target di tab baru tanpa menambah `hit`.
5. Endpoint `/konten/{id}/preview` menambah `hit` lalu redirect ke target yang sama.

Aturan target dari kolom `deskripsi`:

- URL valid (`http://` atau `https://`) → dipakai langsung.
- Path diawali `/` → dianggap path lokal aplikasi.
- Kosong atau tidak valid → fallback ke `/promotor/dashboard`.

## Struktur Proyek

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                 # LoginController, RegisterController
│   │   ├── Webpromotor/          # Controller 13 modul dashboard promotor
│   │   └── ...                   # Controller CMS dan DataController API
│   └── Middleware/
│       └── AdminOnly.php         # Pembatasan akses role admin
└── Models/                       # Model Eloquent

database/
├── migrations/                   # Skema tabel aplikasi
└── seeders/DatabaseSeeder.php    # Data dummy

resources/views/
├── ...                           # View CMS
└── webpromotor/                  # View dashboard promotor

routes/
├── web.php                       # Route CMS dan Webpromotor
└── api.php                       # Route API

public/
├── images/                       # Logo dan gambar modul
├── js/                           # Script dashboard promotor
└── video/                        # Video latar dashboard promotor
```

## API

| Method | Endpoint | Respons |
|---|---|---|
| GET | `/api/konten` | Konten `Active` terurut berdasarkan `order`, dengan relasi `kategori`, `subkategori`, dan `konten_datas` berstatus `Active` |
| GET | `/api/promotor` | Promotor `Active` terurut berdasarkan `urutan`, dengan relasi `details` |

Contoh format respons:

```json
{
  "status": "success",
  "data": []
}
```

## Catatan Sebelum Deploy Produksi

- **Case sensitivity Linux:** file `app/Models/pengguna.php` dan pemanggilan view `pengguna.*` masih bergantung pada filesystem Windows. Rename model menjadi `Pengguna.php` dan samakan kapitalisasi folder view sebelum deploy ke Linux.
- **Middleware detail promotor:** route `POST/PUT/DELETE /promotor/{promotor}/details...` berada di luar middleware `auth`/`AdminOnly`. Bungkus dengan middleware sebelum produksi.
- **Embed publik:** `/promotor/embed/dashboard` dapat diakses tanpa login. Nonaktifkan atau batasi jika tidak untuk publik.
- **Modul promotor masih statis:** halaman modul belum mengambil data dari CMS/API. URL konten data dan detail promotor pada data dummy masih memakai placeholder `https://example.com/...`.
- **Register publik:** `/register` membuat akun pegawai berstatus `Active`. Pertimbangkan menonaktifkan route ini di produksi.
- **Konfigurasi produksi:** set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain, dan kredensial database produksi.
- **File backup:** masih ada file `*.bak`, CSV, dan XLSX data lama yang ter-track di repository.

## Dokumentasi

Untuk arsitektur, matriks akses, peta route lengkap, alur data, skema database, integrasi Webpromotor, troubleshooting, dan riwayat perubahan, lihat:

- [DOKUMENTASI.md](DOKUMENTASI.md)
