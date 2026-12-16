# Purworejo Smart City — Web Dashboard & Webpromotor

Satu aplikasi Laravel untuk:

- **CMS Web Dashboard Purworejo Smart City**: pengelolaan pengguna, kategori, subkategori, konten, konten data, dan promotor.
- **Dashboard Webpromotor ("Purworejo Dalam Monitor")**: dashboard modul pemerintahan di `/promotor/*`, terintegrasi dengan login yang sama.

Dokumentasi lengkap (arsitektur, route, alur kerja, skema database, catatan deploy) ada di [DOKUMENTASI.md](DOKUMENTASI.md).

## Stack

- PHP 8.4+ (disarankan 8.4.28)
- Laravel 13.17
- MySQL 8.4
- Laravel Sanctum

## Mulai Cepat

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Buat database MySQL `webdashboard_purworejo`, lalu atur `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webdashboard_purworejo
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`. Tidak perlu `npm install`/`npm run build` untuk halaman yang ada saat ini.

## Akun Demo

| Username | Password | Role | Akses |
|---|---|---|---|
| `admin` | `admin123` | admin | Seluruh CMS + dashboard promotor |
| `dash` | `password123` | pegawai | Dashboard + baca CMS + promotor |
| `userpromotor` | `password123` | pegawai | Dashboard + baca CMS + promotor |
| `nonaktif` | `password123` | pegawai | Ditolak saat login (status Inactive) |

Pilih role yang sesuai di form login.

## Route Penting

| Path | Keterangan |
|---|---|
| `/login` | Login CMS dan dashboard promotor |
| `/admin` | Dashboard admin |
| `/dashboard` | Dashboard pegawai |
| `/promotor/dashboard` | Dashboard utama Webpromotor (butuh login) |
| `/promotor/embed/dashboard` | Dashboard Webpromotor untuk embed (publik) |
| `/api/konten`, `/api/promotor` | API data JSON |
