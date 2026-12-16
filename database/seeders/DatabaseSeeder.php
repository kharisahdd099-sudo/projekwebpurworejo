<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Kategori;
use App\Models\Konten;
use App\Models\Pengguna;
use App\Models\Promotor;
use App\Models\PromotorDetail;
use App\Models\Subkategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Data dummy untuk pengecekan alur kerja.
     * Password akun: admin = admin123, semua akun pengguna lain = password123.
     */
    public function run(): void
    {
        $this->seedPengguna();
        $this->seedKategoriDanKonten();
        $this->seedPromotor();
    }

    private function seedPengguna(): void
    {
        $daftarPengguna = [
            ['username' => 'admin', 'pengguna' => 'Admin Sistem', 'aplikasi' => 'Dashboard', 'role' => 'admin', 'status' => 'Active', 'password' => 'admin123'],
            ['username' => 'dash', 'pengguna' => 'Kepala Daerah', 'aplikasi' => 'Dashboard', 'role' => 'pegawai', 'status' => 'Active', 'password' => 'password123'],
            ['username' => 'userpromotor', 'pengguna' => 'Operator Promotor', 'aplikasi' => 'User Promotor', 'role' => 'pegawai', 'status' => 'Active', 'password' => 'password123'],
            ['username' => 'dash_setwan', 'pengguna' => 'Setwan Dashboard', 'aplikasi' => 'Setwan', 'role' => 'pegawai', 'status' => 'Active', 'password' => 'password123'],
            ['username' => 'opd_pendidikan', 'pengguna' => 'Dinas Pendidikan', 'aplikasi' => 'User Promotor', 'role' => 'pegawai', 'status' => 'Active', 'password' => 'password123'],
            ['username' => 'nonaktif', 'pengguna' => 'Akun Nonaktif', 'aplikasi' => 'Dashboard', 'role' => 'pegawai', 'status' => 'Inactive', 'password' => 'password123'],
        ];

        foreach ($daftarPengguna as $data) {
            Pengguna::updateOrCreate(
                ['username' => $data['username']],
                [
                    'pengguna' => $data['pengguna'],
                    'aplikasi' => $data['aplikasi'],
                    'role' => $data['role'],
                    'status' => $data['status'],
                    'password' => $data['password'],
                ]
            );
        }

        Admin::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Admin Sistem',
                'password' => Hash::make('admin123'),
            ]
        );

        $penggunaByUsername = Pengguna::pluck('id', 'username');
        $this->penggunaId = $penggunaByUsername->toArray();
    }

    private array $penggunaId = [];

    private function seedKategoriDanKonten(): void
    {
        $this->seedIcon('kategori/satudata.png', public_path('images/satudata.png'));

        $daftarKategori = [
            ['nama_kategori' => 'Informasi Utama', 'aplikasi' => 'Kepala Daerah', 'order' => 1, 'icon' => 'kategori/satudata.png', 'status' => 'Active'],
            ['nama_kategori' => 'Pelayanan Publik', 'aplikasi' => 'Kepala Daerah', 'order' => 2, 'icon' => null, 'status' => 'Active'],
            ['nama_kategori' => 'Keuangan Daerah', 'aplikasi' => 'Dashboard', 'order' => 3, 'icon' => null, 'status' => 'Active'],
            ['nama_kategori' => 'Informasi Promotor', 'aplikasi' => 'Promotor', 'order' => 4, 'icon' => null, 'status' => 'Active'],
            ['nama_kategori' => 'Data Setwan', 'aplikasi' => 'Setwan', 'order' => 5, 'icon' => null, 'status' => 'Inactive'],
            ['nama_kategori' => 'Data OPD', 'aplikasi' => 'User Promotor', 'order' => 6, 'icon' => null, 'status' => 'Active'],
        ];

        $kategoriId = [];
        foreach ($daftarKategori as $data) {
            $kategori = Kategori::updateOrCreate(
                ['nama_kategori' => $data['nama_kategori']],
                $data
            );
            $kategoriId[$data['nama_kategori']] = $kategori->id;
        }

        $daftarSubkategori = [
            ['kategori' => 'Informasi Utama', 'nama_subkategori' => 'Berita Daerah', 'pengguna' => 'Kepala Daerah', 'order' => 1],
            ['kategori' => 'Informasi Utama', 'nama_subkategori' => 'Agenda Kegiatan', 'pengguna' => 'Kepala Daerah', 'order' => 2],
            ['kategori' => 'Pelayanan Publik', 'nama_subkategori' => 'Perizinan', 'pengguna' => 'Kepala Daerah', 'order' => 1],
            ['kategori' => 'Pelayanan Publik', 'nama_subkategori' => 'Pengaduan Masyarakat', 'pengguna' => 'Kepala Daerah', 'order' => 2],
            ['kategori' => 'Keuangan Daerah', 'nama_subkategori' => 'Realisasi Anggaran', 'pengguna' => 'Kepala Daerah', 'order' => 1],
            ['kategori' => 'Keuangan Daerah', 'nama_subkategori' => 'Realisasi Pendapatan', 'pengguna' => 'Kepala Daerah', 'order' => 2],
            ['kategori' => 'Informasi Promotor', 'nama_subkategori' => 'Promotor Utama', 'pengguna' => 'Operator Promotor', 'order' => 1],
            ['kategori' => 'Data Setwan', 'nama_subkategori' => 'Jadwal Rapat', 'pengguna' => 'Setwan Dashboard', 'order' => 1],
            ['kategori' => 'Data OPD', 'nama_subkategori' => 'Data Pendidikan', 'pengguna' => 'Dinas Pendidikan', 'order' => 1],
        ];

        $subkategoriId = [];
        foreach ($daftarSubkategori as $data) {
            $subkategori = Subkategori::updateOrCreate(
                [
                    'kategori_id' => $kategoriId[$data['kategori']],
                    'nama_subkategori' => $data['nama_subkategori'],
                ],
                [
                    'pengguna' => $data['pengguna'],
                    'order' => $data['order'],
                    'status' => 'Active',
                ]
            );
            $subkategoriId[$data['nama_subkategori']] = [
                'id' => $subkategori->id,
                'kategori_id' => $kategoriId[$data['kategori']],
            ];
        }

        $daftarKonten = [
            ['subkategori' => 'Berita Daerah', 'nama_konten' => 'Rilis Berita Pemerintah Daerah', 'url' => '/promotor/dashboard', 'pengguna' => 'dash'],
            ['subkategori' => 'Berita Daerah', 'nama_konten' => 'Siaran Pers Mingguan', 'url' => '/promotor/dashboard', 'pengguna' => 'dash'],
            ['subkategori' => 'Agenda Kegiatan', 'nama_konten' => 'Agenda Pimpinan', 'url' => '/promotor/dashboard', 'pengguna' => 'dash'],
            ['subkategori' => 'Perizinan', 'nama_konten' => 'Izin Usaha', 'url' => '/promotor/perijinan', 'pengguna' => 'opd_pendidikan'],
            ['subkategori' => 'Pengaduan Masyarakat', 'nama_konten' => 'Lapor Pengaduan', 'url' => '/promotor/pengaduan', 'pengguna' => 'opd_pendidikan'],
            ['subkategori' => 'Realisasi Anggaran', 'nama_konten' => 'Realisasi Anggaran Bulanan', 'url' => '/promotor/realisasi-anggaran', 'pengguna' => 'dash_setwan'],
            ['subkategori' => 'Realisasi Pendapatan', 'nama_konten' => 'Realisasi Pendapatan Daerah', 'url' => '/promotor/keuangan', 'pengguna' => 'dash_setwan'],
            ['subkategori' => 'Promotor Utama', 'nama_konten' => 'Daftar Promotor Aktif', 'url' => '/promotor/dashboard', 'pengguna' => 'userpromotor'],
            ['subkategori' => 'Jadwal Rapat', 'nama_konten' => 'Jadwal Rapat DPRD', 'url' => '/promotor/dashboard', 'pengguna' => 'dash_setwan'],
            ['subkategori' => 'Data Pendidikan', 'nama_konten' => 'Data Sekolah', 'url' => '/promotor/statistik', 'pengguna' => 'opd_pendidikan'],
        ];

        $kontenId = [];
        foreach ($daftarKonten as $index => $data) {
            $sub = $subkategoriId[$data['subkategori']];
            $konten = Konten::updateOrCreate(
                [
                    'subkategori_id' => $sub['id'],
                    'nama_konten' => $data['nama_konten'],
                ],
                [
                    'pengguna_id' => $this->penggunaId[$data['pengguna']],
                    'kategori_id' => $sub['kategori_id'],
                    'order' => $index + 1,
                    'konten' => 'Konten dummy untuk pengujian: ' . $data['nama_konten'],
                    'deskripsi' => $data['url'],
                    'hit' => $index * 5,
                    'status' => $index === 9 ? 'Inactive' : 'Active',
                ]
            );
            $kontenId[$data['nama_konten']] = $konten->id;
        }

        $daftarKontenData = [
            ['konten' => 'Rilis Berita Pemerintah Daerah', 'order' => 1, 'tipe' => 'Datatable', 'height' => null, 'url' => 'https://example.com/api/berita', 'col' => 12, 'nama' => 'Tabel Berita', 'deskripsi' => 'Endpoint tabel berita', 'status' => 'Active'],
            ['konten' => 'Rilis Berita Pemerintah Daerah', 'order' => 2, 'tipe' => 'Frame', 'height' => 580, 'url' => 'https://example.com/frame/berita', 'col' => 6, 'nama' => 'Frame Berita', 'deskripsi' => 'Embed halaman berita', 'status' => 'Active'],
            ['konten' => 'Rilis Berita Pemerintah Daerah', 'order' => 3, 'tipe' => 'Chart Bar', 'height' => null, 'url' => 'https://example.com/api/chart-kunjungan', 'col' => 6, 'nama' => 'Grafik Kunjungan', 'deskripsi' => 'Grafik batang kunjungan', 'status' => 'Inactive'],
            ['konten' => 'Realisasi Anggaran Bulanan', 'order' => 1, 'tipe' => 'Chart Line', 'height' => null, 'url' => 'https://example.com/api/realisasi-bulanan', 'col' => 8, 'nama' => 'Tren Realisasi', 'deskripsi' => 'Grafik garis realisasi', 'status' => 'Active'],
            ['konten' => 'Realisasi Anggaran Bulanan', 'order' => 2, 'tipe' => 'Chart Pie', 'height' => null, 'url' => 'https://example.com/api/komposisi-anggaran', 'col' => 4, 'nama' => 'Komposisi Anggaran', 'deskripsi' => 'Grafik pie komposisi', 'status' => 'Active'],
            ['konten' => 'Daftar Promotor Aktif', 'order' => 1, 'tipe' => 'Datatable', 'height' => null, 'url' => 'https://example.com/api/promotor', 'col' => 12, 'nama' => 'Tabel Promotor', 'deskripsi' => 'Endpoint data promotor', 'status' => 'Active'],
        ];

        foreach ($daftarKontenData as $data) {
            DB::table('konten_datas')->updateOrInsert(
                [
                    'konten_id' => $kontenId[$data['konten']],
                    'nama' => $data['nama'],
                ],
                [
                    'order' => $data['order'],
                    'tipe' => $data['tipe'],
                    'height' => $data['height'],
                    'url' => $data['url'],
                    'col' => $data['col'],
                    'deskripsi' => $data['deskripsi'],
                    'status' => $data['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    private function seedPromotor(): void
    {
        $this->seedIcon('icons/promotor/logo.png', public_path('images/logo.png'));

        $daftarPromotor = [
            ['menu' => 'Promotor Utama', 'deskripsi' => 'Menu promotor utama', 'urutan' => 1, 'icon' => 'icons/promotor/logo.png', 'hit' => 12, 'status' => 'Active'],
            ['menu' => 'Promotor Pelayanan', 'deskripsi' => 'Menu pelayanan publik', 'urutan' => 2, 'icon' => null, 'hit' => 7, 'status' => 'Active'],
            ['menu' => 'Promotor Keuangan', 'deskripsi' => 'Menu informasi keuangan', 'urutan' => 3, 'icon' => null, 'hit' => 3, 'status' => 'Active'],
            ['menu' => 'Promotor Nonaktif', 'deskripsi' => 'Menu yang sedang nonaktif', 'urutan' => 4, 'icon' => null, 'hit' => 0, 'status' => 'Inactive'],
        ];

        $detailPromotor = [
            ['promotor' => 'Promotor Utama', 'urutan' => 1, 'tipe' => 'Frame', 'url' => 'https://example.com/frame/promotor', 'col' => 12, 'nama' => 'Halaman Promotor', 'deskripsi' => 'Frame halaman promotor', 'status' => 'Active'],
            ['promotor' => 'Promotor Utama', 'urutan' => 2, 'tipe' => 'Datatable', 'url' => 'https://example.com/api/promotor-detail', 'col' => 6, 'nama' => 'Tabel Promotor', 'deskripsi' => 'Tabel data promotor', 'status' => 'Active'],
            ['promotor' => 'Promotor Pelayanan', 'urutan' => 1, 'tipe' => 'Chart Bar', 'url' => 'https://example.com/api/layanan', 'col' => 6, 'nama' => 'Grafik Layanan', 'deskripsi' => 'Grafik layanan publik', 'status' => 'Active'],
            ['promotor' => 'Promotor Pelayanan', 'urutan' => 2, 'tipe' => 'Chart Pie', 'url' => 'https://example.com/api/layanan-pie', 'col' => 6, 'nama' => 'Komposisi Layanan', 'deskripsi' => 'Komposisi jenis layanan', 'status' => 'Disable'],
            ['promotor' => 'Promotor Keuangan', 'urutan' => 1, 'tipe' => 'Chart Line', 'url' => 'https://example.com/api/keuangan', 'col' => 12, 'nama' => 'Grafik Keuangan', 'deskripsi' => 'Grafik tren keuangan', 'status' => 'Active'],
        ];

        $promotorId = [];
        foreach ($daftarPromotor as $data) {
            $promotor = Promotor::updateOrCreate(
                ['menu' => $data['menu']],
                $data
            );
            $promotorId[$data['menu']] = $promotor->id;
        }

        foreach ($detailPromotor as $data) {
            PromotorDetail::updateOrCreate(
                [
                    'promotor_id' => $promotorId[$data['promotor']],
                    'nama' => $data['nama'],
                ],
                [
                    'urutan' => $data['urutan'],
                    'tipe' => $data['tipe'],
                    'url' => $data['url'],
                    'col' => $data['col'],
                    'deskripsi' => $data['deskripsi'],
                    'status' => $data['status'],
                ]
            );
        }
    }

    private function seedIcon(string $relativePath, string $sourcePath): void
    {
        if (!is_file($sourcePath)) {
            return;
        }

        $target = storage_path('app/public/' . $relativePath);
        if (!is_file($target)) {
            @mkdir(dirname($target), 0775, true);
            copy($sourcePath, $target);
        }
    }
}
