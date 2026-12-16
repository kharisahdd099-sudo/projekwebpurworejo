# Dokumentasi Web Dashboard Purworejo

Aplikasi Laravel gabungan untuk:

- **CMS Web Dashboard Purworejo Smart City** — pengelolaan pengguna, kategori, subkategori, konten, konten data, dan promotor.
- **Dashboard Webpromotor ("Purworejo Dalam Monitor")** — dashboard modul pemerintahan yang diakses lewat prefix `/promotor`.

Dokumen ini menjelaskan kondisi project saat ini: arsitektur, instalasi, akun demo, hak akses, route, alur data, skema database, dan catatan sebelum deploy.

---

## 1. Ringkasan Perubahan

Repo awal berisi kerangka Laravel dengan migrasi dan tampilan yang belum lengkap. Perbaikan yang sudah dilakukan:

- Merapikan migrasi tabel `penggunas`, `kategori`, `subkategoris`, `kontens`, `admins`, `promotors`, dan `promotor_details`.
- Menambah migrasi tabel `konten_datas`.
- Menghapus migrasi duplikat yang menambah kolom yang sama berulang kali.
- Mengisi `DatabaseSeeder` dengan data dummy untuk seluruh alur kerja.
- Menambah view yang sebelumnya hilang: `Kategori/create.blade.php` dan `subkategori/create.blade.php`.
- Memperbaiki alur login (pilihan role admin/pegawai) dan redirect sesuai role.
- Menambah endpoint proxy `fetch-api` untuk konten data dan detail promotor.
- Menggabungkan project `webpromotor` ke project ini pada prefix `/promotor` dengan satu autentikasi.
- Memperbarui tampilan dashboard promotor dari upstream (background video) dan merapikan ukuran container untuk desktop, tablet, serta mobile.

---

## 2. Arsitektur

### Stack

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.4.28 (disarankan; `composer.lock` saat ini membutuhkan minimal 8.4.1 karena dependency Symfony 8.2) |
| Laravel | ^13.17 |
| Database | MySQL 8.4 (`webdashboard_purworejo`) |
| Autentikasi API | Laravel Sanctum |
| Frontend | Blade, CSS inline, CDN Font Awesome/Google Fonts/Chart.js |
| Build asset | Tidak wajib (`npm`/Vite hanya dipakai `welcome.blade.php`) |

### Struktur Folder Penting

| Lokasi | Isi |
|---|---|
| `app/Http/Controllers/` | Controller CMS: `AdminController`, `KategoriController`, `SubkategoriController`, `KontenController`, `PenggunaController`, `PromotorController`, `PromotorDetailController`, `DataController` |
| `app/Http/Controllers/Auth/` | `LoginController`, `RegisterController` |
| `app/Http/Controllers/Webpromotor/` | Controller dashboard promotor (13 modul) |
| `app/Http/Middleware/AdminOnly.php` | Middleware khusus role `admin` |
| `app/Models/` | Model Eloquent |
| `resources/views/` | View CMS (`admin`, `auth`, `Kategori`, `konten`, `layouts`, `Pengguna`, `promotor`, `subkategori`) |
| `resources/views/webpromotor/` | View dashboard promotor (13 halaman + `barang-jasa/index.blade.php`) |
| `routes/web.php` | Route web CMS dan dashboard promotor |
| `routes/api.php` | Route API data untuk konsumen eksternal |
| `public/images/` | Logo dan gambar modul |
| `public/js/` | Script dashboard promotor |
| `public/video/PROFIL PURWOREJO.mp4` | Video latar dashboard promotor |
| `storage/app/public/` | Upload icon kategori dan icon promotor (hasil `storage:link`) |

### Pemetaan Model ke Tabel

| Model | Nama Tabel | Catatan |
|---|---|---|
| `Pengguna` | `penggunas` | Dipakai untuk login semua user (`admin` dan `pegawai`) |
| `Admin` | `admins` | Data admin terpisah; password di-hash |
| `Kategori` | `kategori` | Nama tabel **singular**, bukan `kategoris` |
| `Subkategori` | `subkategoris` | Relasi `kategori_id` ke `kategori.id` |
| `Konten` | `kontens` | Relasi ke `kategori`, `subkategori`, `Pengguna` |
| `Promotor` | `promotors` | Relasi `hasMany` ke `PromotorDetail` |
| `PromotorDetail` | `promotor_details` | Relasi ke `promotors` |
| `User` | `users` | Sisa skeleton Laravel, bukan tabel login utama |

---

## 3. Kebutuhan Sistem

- PHP 8.4+ dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `intl`, `zip`, `sqlite3` (untuk test), `mysqli`.
- Composer 2.
- MySQL 8.4 (Laragon sudah menyediakan).
- Tidak perlu Node.js untuk menjalankan halaman yang ada sekarang.

---

## 4. Instalasi Lokal

1. Install dependency:

   ```bash
   composer install
   ```

2. Salin konfigurasi environment:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

3. Buat database MySQL, misalnya `webdashboard_purworejo`, lalu sesuaikan `.env`:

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

4. Migrasi dan isi data dummy:

   ```bash
   php artisan migrate:fresh --seed
   ```

5. Buat symlink storage (untuk icon upload):

   ```bash
   php artisan storage:link
   ```

6. Jalankan server:

   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

   Buka `http://127.0.0.1:8000`.

Jika PHP default di mesin masih 8.3 dan Composer gagal karena constraint, gunakan PHP 8.4, misalnya di Laragon:

```powershell
C:\laragon\bin\php\php-8.4.28-Win32-vs17-x64\php.exe artisan migrate:fresh --seed
C:\laragon\bin\php\php-8.4.28-Win32-vs17-x64\php.exe artisan serve --host=127.0.0.1 --port=8000
```

---

## 5. Akun Demo

Semua akun ada di tabel `penggunas`:

| Username | Password | Role | Aplikasi | Status | Pengguna |
|---|---|---|---|---|---|
| `admin` | `admin123` | admin | Dashboard | Active | Admin Sistem |
| `dash` | `password123` | pegawai | Dashboard | Active | Kepala Daerah |
| `userpromotor` | `password123` | pegawai | User Promotor | Active | Operator Promotor |
| `dash_setwan` | `password123` | pegawai | Setwan | Active | Setwan Dashboard |
| `opd_pendidikan` | `password123` | pegawai | User Promotor | Active | Dinas Pendidikan |
| `nonaktif` | `password123` | pegawai | Dashboard | Inactive | Akun Nonaktif |

Saat login, pilih **jenis pengguna** yang sesuai dengan role akun. Role yang tidak cocok akan ditolak.

Data dummy lain yang di-seed:

- 6 kategori, 9 subkategori, 10 konten (1 konten `Inactive`).
- 6 konten data dengan tipe `Datatable`, `Frame`, `Chart Bar`, `Chart Line`, `Chart Pie`.
- 4 promotor (1 `Inactive`) dan 5 detail promotor.
- 1 baris admin di tabel `admins`.

Konten dummy memakai path lokal (`/promotor/dashboard`, `/promotor/perijinan`, dan seterusnya). URL konten data dan detail promotor masih memakai `https://example.com/...` sebagai placeholder endpoint.

---

## 6. Autentikasi dan Hak Akses

Login memakai tabel `penggunas` dengan pilihan role:

- Role `admin` diarahkan ke `/admin` setelah login.
- Role `pegawai` diarahkan ke `/dashboard` setelah login.
- Akun berstatus `Inactive` tidak bisa login.
- Password disimpan ter-hash melalui cast `hashed` pada model `Pengguna`.

### Matriks Akses

| Area | Guest | Pegawai | Admin |
|---|---|---|---|
| `/login`, `/register` | Ya | — | — |
| `/dashboard` | Tidak | Ya | Ya |
| Index/show CMS (`/pengguna`, `/kategori`, `/subkategori`, `/konten`, `/promotor`, `/admin`) | Tidak | Ya | Ya |
| CRUD CMS (create/store/edit/update/delete) | Tidak | 403 | Ya |
| Dashboard promotor `/promotor/*` | Tidak | Ya | Ya |
| `/promotor/embed/dashboard` | Ya (publik) | Ya | Ya |
| `/konten/{id}/preview` | Ya | Ya | Ya |
| `/api/konten`, `/api/promotor` | Ya | Ya | Ya |
| `/promotor/{id}/preview` | Tidak | Ya | Ya |

Catatan:

- Middleware `AdminOnly` memeriksa `Auth::check()` lalu role dari data user/session. Role selain `admin` mendapat `403`.
- Register publik membuat akun `pegawai` berstatus `Active`.
- Route ubah/hapus detail promotor (`POST/PUT/DELETE /promotor/{promotor}/details...`) saat ini didefinisikan di luar middleware auth/admin. Lihat bagian Catatan Sebelum Deploy.

---

## 7. Peta Route

### CMS dan Autentikasi

| Method | Path | Nama Route | Keterangan |
|---|---|---|---|
| GET | `/` | — | Redirect ke `/login` |
| GET/POST | `/login` | `login`, `login.process` | Login dengan username, password, role |
| GET/POST | `/register` | `register`, `register.process` | Registrasi pegawai |
| POST | `/logout` | `logout` | Logout |
| GET | `/dashboard` | `dashboard` | Dashboard pegawai |
| GET | `/admin` | `admin.index` | Dashboard admin |
| GET | `/pengguna` | `pengguna.index` | Daftar pengguna |
| GET | `/kategori` | `kategori.index` | Daftar kategori |
| GET | `/kategori/{pengguna}` | `kategori.show` | Kategori per pengguna |
| GET | `/subkategori` | `subkategori.index` | Daftar subkategori |
| GET | `/subkategori/{kategori}` | `subkategori.show` | Subkategori per kategori |
| GET | `/konten` | `konten.index` | Daftar konten |
| GET | `/konten/{subkategori}` | `konten.show` | Konten per subkategori |
| GET | `/kontendata/{konten}` | `konten.data` | Detail konten data |
| GET | `/promotor` | `promotor.index` | Daftar promotor |
| GET | `/promotor/{promotor}` | `promotor.show` | Detail promotor |
| GET | `/promotor/{promotor}/preview` | `promotor.preview` | Preview halaman promotor |
| GET | `/promotor/fetch-api/{detail}` | `promotor.fetch_api` | Proxy JSON untuk detail promotor |
| GET | `/kontendata/fetch-api/{id}` | `kontendata.fetch_api` | Proxy JSON untuk konten data |
| GET | `/konten/{konten}/preview` | `konten.preview` | Increment `hit`, lalu redirect ke target |
| GET | `/admin/previewkonten/{id}` | `admin.previewkonten` | Alias preview konten |

CRUD admin (semua di bawah middleware `auth` + `AdminOnly`):

- Resource `pengguna`, `kategori`, `subkategori`, `konten`, `promotor`, `admin` (kecuali `index` dan `show`).
- `POST /kontendata/{konten}` → `kontendata.store`
- `PUT /kontendata/item/{item}` → `kontendata.update`
- `DELETE /kontendata/item/{item}` → `kontendata.destroy`

### Dashboard Webpromotor

Semua route di bawah ini memakai middleware `auth`, prefix `/promotor`, dan prefix nama `webpromotor.`:

| Path | Nama Route | Modul |
|---|---|---|
| `/promotor/dashboard` | `webpromotor.dashboard` | Dashboard utama |
| `/promotor/barang-jasa` | `webpromotor.barang-jasa.index` | Barang dan Jasa |
| `/promotor/keuangan` | `webpromotor.keuangan.index` | Keuangan Daerah |
| `/promotor/statistik` | `webpromotor.statistik.index` | Statistik |
| `/promotor/pengaduan` | `webpromotor.pengaduan.index` | Pengaduan |
| `/promotor/perijinan` | `webpromotor.perijinan.index` | Perijinan |
| `/promotor/surat-elektronik` | `webpromotor.surat-elektronik.index` | Surat Elektronik |
| `/promotor/jdihn` | `webpromotor.jdihn.index` | JDIHN |
| `/promotor/kepegawaian` | `webpromotor.kepegawaian.index` | Kepegawaian |
| `/promotor/kependudukan` | `webpromotor.kependudukan.index` | Kependudukan |
| `/promotor/ppdb` | `webpromotor.ppdb.index` | PPDB |
| `/promotor/harga-komoditas` | `webpromotor.harga-komoditas.index` | Harga Komoditas |
| `/promotor/realisasi-anggaran` | `webpromotor.realisasi-anggaran.index` | Realisasi Anggaran |
| `/promotor/embed/dashboard` | `webpromotor.embed.dashboard` | Dashboard publik untuk embed (tanpa login) |

### API

| Method | Path | Keterangan |
|---|---|---|
| GET | `/api/konten` | Konten `Active` + relasi `kategori`, `subkategori`, dan `konten_datas` `Active` |
| GET | `/api/promotor` | Promotor `Active` + relasi `details` |
| GET | `/api/user` | User Sanctum (butuh token) |

Format respons `/api/konten` dan `/api/promotor`:

```json
{
  "status": "success",
  "data": []
}
```

---

## 8. Alur Kerja Data

### Hierarki Konten

```text
Kategori (tabel kategori)
└── Subkategori (subkategoris.kategori_id)
    └── Konten (kontens.subkategori_id, kontens.kategori_id)
        └── Konten Data (konten_datas.konten_id)
```

- **Kategori**: nama, aplikasi, urutan (`order`), icon (upload ke disk `public`, folder `kategori`), status.
- **Subkategori**: kategori, nama, pengguna/OPD (string), urutan, status.
- **Konten**: subkategori, kategori, pengguna (`pengguna_id`), urutan, nama, isi, deskripsi, `hit`, status.
  - Kolom `pengguna` (string lama) dan `pengguna_id` (foreign key ke `penggunas`) sama-sama ada di tabel.
- **Konten Data**: konten, urutan, tipe (`Datatable`, `Frame`, `Chart Bar`, `Chart Line`, `Chart Pie`), `height` (untuk frame), `url`, `col` (1–12), nama, deskripsi, status.

### Tombol View dan Preview Konten

Kolom `deskripsi` pada konten berfungsi sebagai target URL dashboard promotor.

- Jika `deskripsi` adalah URL valid (`http://...` / `https://...`), target memakai URL tersebut.
- Jika `deskripsi` diawali `/`, target dianggap path lokal aplikasi (contoh `/promotor/keuangan`).
- Jika kosong/tidak valid, fallback ke `/promotor/dashboard`.

Perilaku tombol:

- **View** di halaman daftar konten membuka target langsung di tab baru dan **tidak** menambah `hit`.
- **Preview** (`/konten/{id}/preview`) menambah `hit` satu kali lalu redirect ke target yang sama.
- Form edit yang dibuka dari preview mengirim `from_preview`, lalu setelah update diarahkan kembali ke preview.

### Konten Data dan Proxy API

- Setiap konten data menyimpan `url` endpoint sumber data.
- `GET /kontendata/fetch-api/{id}` mengambil baris `konten_datas`, lalu melakukan HTTP GET ke `url` dengan timeout 10 detik dan mengembalikan:

  ```json
  { "success": true, "data": "<respons JSON upstream>" }
  ```

- Jika data tidak ditemukan → HTTP 404 dengan `success: false`.
- Jika upstream gagal/timeout → HTTP 502 dengan `success: false`.
- Endpoint ini dipakai oleh halaman preview konten.

### Promotor dan Detail Promotor

- **Promotor**: urutan, menu, deskripsi, `hit`, icon, status.
- **PromotorDetail**: promotor, urutan, tipe (`Frame`, `Datatable`, `Chart Bar`, `Chart Line`, `Chart Pie`), `height`, `url`, `col`, nama, deskripsi, status (`Active`/`Disable`).
- `GET /promotor/fetch-api/{detail}` adalah proxy serupa untuk `promotor_details.url`.
- Halaman preview promotor saat ini masih berupa tampilan statis, belum memanggil proxy tersebut.

---

## 9. Skema Database

Tabel utama:

| Tabel | Kolom Penting |
|---|---|
| `penggunas` | `id`, `aplikasi`, `pengguna`, `username` (unik), `password`, `role` (`admin`/`pegawai`, default `pegawai`), `status` (`Active`/`Inactive`), timestamps |
| `admins` | `id`, `username` (unik), `nama`, `password`, timestamps |
| `kategori` | `id`, `nama_kategori`, `aplikasi`, `order`, `icon`, `status`, timestamps |
| `subkategoris` | `id`, `kategori_id` (FK cascade), `pengguna`, `nama_subkategori`, `order`, `status`, timestamps |
| `kontens` | `id`, `pengguna` (string lama), `pengguna_id` (FK ke `penggunas`, null on delete), `kategori_id`, `subkategori_id`, `order`, `nama_konten`, `konten`, `deskripsi`, `hit`, `status`, timestamps |
| `konten_datas` | `id`, `konten_id` (FK cascade), `order`, `tipe`, `height`, `url`, `col`, `nama`, `deskripsi`, `status`, timestamps |
| `promotors` | `id`, `urutan`, `menu`, `deskripsi`, `hit`, `icon`, `status`, timestamps |
| `promotor_details` | `id`, `promotor_id` (FK cascade), `urutan`, `tipe`, `height`, `url`, `col`, `nama`, `deskripsi`, `status`, timestamps |

Tabel bawaan Laravel: `users`, `sessions`, `cache`, `jobs`, `personal_access_tokens`.

---

## 10. Integrasi Dashboard Promotor

Dashboard promotor berasal dari repo `webpromotor` (upstream commit `75325f7`) dan sudah digabung ke aplikasi ini:

- Controller disalin ke `app/Http/Controllers/Webpromotor/` dengan namespace `App\Http\Controllers\Webpromotor`.
- View disalin ke `resources/views/webpromotor/` dan semua referensi route diubah ke `webpromotor.*`.
- Login dashboard promotor disatukan memakai login CMS (`penggunas`). `AuthController` dan halaman login lama dari `webpromotor` tidak dipakai.
- Asset yang ditambahkan: `public/images/PROMOTOR.jpg`, `PWJ.jpg`, `pwjsmcty.png`, `public/js/dashboard-add-data-btn.js`, `dashboard-sidebar-hover.js`, dan video `public/video/PROFIL PURWOREJO.mp4` (±76 MB).
- Route publik `/promotor/embed/dashboard` disediakan untuk kebutuhan embed dashboard tanpa login.
- Halaman publik `/promotor` dari upstream **tidak** diikutkan karena bentrok dengan daftar promotor CMS dan masih memanggil endpoint yang belum ada (`/api/promotor-data`).
- Dashboard utama memakai view statis (tanpa self-HTTP ke API), sehingga tidak bergantung pada pemanggilan HTTP internal.
- Tampilan dashboard sudah disesuaikan: container maksimal sekitar 1480px, grid 5 kolom di desktop, 3 kolom di tablet, 2 kolom di mobile, serta layout ringkas untuk layar pendek (1366×768).

---

## 11. Troubleshooting

- **Composer gagal karena versi PHP**: pastikan memakai PHP 8.4.1+; PHP 8.3 akan ditolak oleh `composer.lock` saat ini.
- **Error koneksi database**: cek `DB_*` di `.env`, pastikan MySQL Laragon berjalan dan database sudah dibuat.
- **Perubahan kode/view tidak muncul**: jalankan `php artisan view:clear` dan `php artisan config:clear`, atau `php artisan optimize:clear`.
- **Icon tidak tampil**: jalankan `php artisan storage:link`.
- **Halaman promotor redirect ke login**: memang butuh login. Untuk tampilan publik gunakan `/promotor/embed/dashboard`.
- **Fetch API mengembalikan 502**: endpoint `url` di konten data/detail promotor tidak bisa dijangkau (data dummy memakai `example.com`).

---

## 12. Catatan Sebelum Deploy Produksi

1. **Case sensitivity Linux**: file model `app/Models/pengguna.php` dan pemanggilan view `pengguna.*` mengandalkan filesystem Windows yang tidak membedakan huruf besar/kecil. Di Linux, rename ke `app/Models/Pengguna.php` dan samakan nama folder view (`Pengguna` vs `pengguna`) agar autoload dan view ditemukan.
2. **Route detail promotor belum diproteksi**: `POST/PUT/DELETE /promotor/{promotor}/details...` masih di luar middleware `auth`/`AdminOnly`. Bungkus dengan middleware sebelum produksi.
3. **Embed publik**: `/promotor/embed/dashboard` bisa diakses tanpa login; nonaktifkan atau batasi jika tidak untuk publik.
4. **Register publik**: route `/register` membuat akun pegawai aktif; pertimbangkan menonaktifkan di produksi.
5. **Konten modul promotor masih statis**: halaman modul (`/promotor/keuangan`, `/promotor/statistik`, dst.) belum mengambil data dari CMS/API. Endpoint konten data dan detail promotor masih placeholder `example.com`.
6. **File `.bak` dan file data lama**: masih ada file backup di repo (`*.bak`, CSV/XLSX). Bersihkan jika tidak diperlukan.
7. **Konfigurasi produksi**: set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` domain sebenarnya, serta kredensial database produksi.
8. **Belum ada test otomatis**: verifikasi saat ini dilakukan manual (curl/smoke test halaman dan alur CRUD).

---

## 13. Riwayat Singkat

| Tanggal | Perubahan |
|---|---|
| 2026-12-15 | Setup environment, perbaikan migrasi, seeder dummy, view create yang hilang, proxy fetch-api |
| 2026-12-16 | Migrasi ke MySQL, merge `webpromotor` ke `/promotor`, commit `50a5c5e` |
| 2026-12-16 | Sinkronisasi tampilan dashboard promotor terbaru (video background + embed route) |
| 2026-12-16 | Penyesuaian ukuran/responsif dashboard promotor dan dokumentasi project |
