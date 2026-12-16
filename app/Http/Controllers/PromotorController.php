<?php

namespace App\Http\Controllers;

use App\Models\Promotor;
use App\Models\PromotorDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PromotorController extends Controller
{
    public function fetchApi(PromotorDetail $detail)
    {
        try {
            $response = Http::timeout(10)->get($detail->url);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dari server.',
            ], 502);
        }

        if (!$response->successful()) {
            return response()->json([
                'success' => false,
                'message' => 'Server sumber mengembalikan status ' . $response->status() . '.',
            ], 502);
        }

        return response()->json([
            'success' => true,
            'data' => $response->json(),
        ]);
    }

    // ==========================================
    // MENAMPILKAN DAFTAR PROMOTOR
    // ==========================================
    public function index()
    {
        $promotors = Promotor::orderBy('urutan', 'asc')->get();

        return view('promotor.index', compact('promotors'));
    }

    // ==========================================
    // FORM TAMBAH PROMOTOR
    // ==========================================
    public function create()
    {
        return view('promotor.create');
    }

    // ==========================================
    // MENYIMPAN DATA PROMOTOR
    // ==========================================
    public function store(Request $request)
    {
        $data = $request->validate([
            'urutan'    => 'required|integer|min:1',
            'menu'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'hit'       => 'nullable|integer|min:0',
            'icon'      => 'nullable|file|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'status'    => 'required|in:Active,Inactive',
        ], [
            'urutan.required' => 'Urutan wajib diisi.',
            'urutan.integer'  => 'Urutan harus berupa angka.',
            'urutan.min'      => 'Urutan minimal 1.',
            'menu.required'   => 'Menu wajib diisi.',
            'menu.max'        => 'Menu maksimal 255 karakter.',
            'icon.file'       => 'File icon tidak valid.',
            'icon.mimes'      => 'Format icon harus PNG, JPG, JPEG, SVG, atau WEBP.',
            'icon.max'        => 'Ukuran icon maksimal 2MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status yang dipilih tidak valid.',
        ]);

        $data['hit'] = $data['hit'] ?? 0;

        // Upload icon
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store(
                'icons/promotor',
                'public'
            );
        }

        Promotor::create($data);

        return redirect()
            ->route('promotor.index')
            ->with('success', 'Data promotor berhasil ditambahkan.');
    }

    // ==========================================
    // MENAMPILKAN DETAIL PROMOTOR
    // ==========================================
    
    public function show(Promotor $promotor)
    {
        $details = $promotor->details()
            ->where('promotor_id', $promotor->id)
            ->orderBy('urutan', 'asc')
            ->get();

        return view('promotor.show', compact(
            'promotor',
            'details'
        ));
    }


    // ==========================================
    // MENAMPILKAN PREVIEW PROMOTOR
    // ==========================================
    public function preview(Promotor $promotor)
{
    // Tambahkan jumlah kunjungan
    $promotor->increment('hit');

    // Ambil semua menu promotor yang aktif
    $promotors = Promotor::where('status', 'Active')
        ->orderBy('urutan', 'asc')
        ->get();

    // Jika menu yang dipilih tidak aktif, tetap tampilkan menu tersebut
    if (!$promotors->contains('id', $promotor->id)) {
        $promotors->push($promotor);
        $promotors = $promotors->sortBy('urutan')->values();
    }

    // Siapkan data menu dan kartu
    $promotorMenus = $promotors->map(function ($item) {
        return [
            'id' => $item->id,
            'menu' => $item->menu,
            'deskripsi' => $item->deskripsi,
            'icon' => $item->icon
                ? asset('storage/' . $item->icon)
                : null,
            'cards' => $this->getCardsByMenu($item),
        ];
    })->values();

    return view('promotor.preview', [
        'activePromotor' => $promotor,
        'promotorMenus' => $promotorMenus,
    ]);
}

    // ==========================================
    // FORM EDIT PROMOTOR
    // ==========================================
    public function edit(Promotor $promotor)
    {
        return view('promotor.edit', compact('promotor'));
    }

    // ==========================================
    // MEMPERBARUI DATA PROMOTOR
    // ==========================================
    public function update(Request $request, Promotor $promotor)
    {
        $data = $request->validate([
            'urutan'    => 'required|integer|min:1',
            'menu'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'hit'       => 'nullable|integer|min:0',
            'icon'      => 'nullable|file|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'status'    => 'required|in:Active,Inactive',
        ], [
            'urutan.required' => 'Urutan wajib diisi.',
            'urutan.integer'  => 'Urutan harus berupa angka.',
            'urutan.min'      => 'Urutan minimal 1.',
            'menu.required'   => 'Menu wajib diisi.',
            'menu.max'        => 'Menu maksimal 255 karakter.',
            'icon.file'       => 'File icon tidak valid.',
            'icon.mimes'      => 'Format icon harus PNG, JPG, JPEG, SVG, atau WEBP.',
            'icon.max'        => 'Ukuran icon maksimal 2MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status yang dipilih tidak valid.',
        ]);

        // Pertahankan jumlah hit sebelumnya
        $data['hit'] = $data['hit'] ?? $promotor->hit ?? 0;

        // Upload icon baru jika ada
        if ($request->hasFile('icon')) {

            // Hapus icon lama
            if (
                $promotor->icon &&
                Storage::disk('public')->exists($promotor->icon)
            ) {
                Storage::disk('public')->delete($promotor->icon);
            }

            $data['icon'] = $request->file('icon')->store(
                'icons/promotor',
                'public'
            );

        } else {

            // Jika tidak upload icon baru,
            // gunakan icon yang lama
            unset($data['icon']);
        }

        $promotor->update($data);

        return redirect()
            ->route('promotor.index')
            ->with('success', 'Data promotor berhasil diperbarui.');
    }

    // ==========================================
    // MENGHAPUS DATA PROMOTOR
    // ==========================================
    public function destroy(Promotor $promotor)
    {
        // Hapus icon dari storage
        if (
            $promotor->icon &&
            Storage::disk('public')->exists($promotor->icon)
        ) {
            Storage::disk('public')->delete($promotor->icon);
        }

        $promotor->delete();

        return redirect()
            ->route('promotor.index')
            ->with('success', 'Data promotor berhasil dihapus.');
    }

    // ==========================================
    // MENENTUKAN KARTU BERDASARKAN MENU
    // ==========================================
    private function getCardsByMenu(Promotor $promotor)
    {
        $namaMenu = strtoupper(trim($promotor->menu));

        // DATA KEUANGAN DAERAH
        if ($namaMenu === 'DATA KEUANGAN DAERAH') {
            return [
                [
                    'title' => 'Total Surat Pertanggung Jawaban (SPJ)',
                    'desc' => 'Deskripsi Total Surat Pertanggung Jawaban (SPJ) berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
                [
                    'title' => 'Pendapatan Asli Desa Tahun 2021',
                    'desc' => '',
                    'tall' => false
                ],
                [
                    'title' => 'Pendapatan Transfer Desa Tahun 2021',
                    'desc' => '',
                    'tall' => false
                ],
                [
                    'title' => 'Akumulasi Pendapatan Desa Tahun 2021',
                    'desc' => '',
                    'tall' => false
                ],
                [
                    'title' => 'Akumulasi Belanja Desa Tahun 2021',
                    'desc' => '',
                    'tall' => false
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Purwodadi Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Ngombol Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Bagelen Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Bagelen Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Kaligesing Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Kaligesing Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Banyuurip Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Banyuurip Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Bayan Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Bayan Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Kutoarjo Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Kutoarjo Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Butuh Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Butuh Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Pituruh Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Pituruh Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Kemiri Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Kemiri Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Bruno Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Bruno Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Gebang Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Gebang Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Loano Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Loano Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran Desa di Kecamatan Bener Tahun 2021',
                    'desc' => 'Anggaran Desa di Kecamatan Bener Tahun 2021 berdasarkan data dari aplikasi siskeudes',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran OPD Tahun 2019',
                    'desc' => 'Anggaran tiap OPD pada Tahun 2019 berdasarkan data dari aplikasi SIMDA',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran OPD Tahun 2020',
                    'desc' => 'Anggaran tiap OPD pada Tahun 2020 berdasarkan data dari aplikasi SIMDA',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran OPD Tahun 2021',
                    'desc' => 'Anggaran tiap OPD pada Tahun 2021 berdasarkan data dari aplikasi SIMDA',
                    'tall' => true
                ],
                [
                    'title' => 'Anggaran OPD Tahun 2022',
                    'desc' => 'Anggaran tiap OPD pada Tahun 2022 berdasarkan data dari aplikasi SIMDA',
                    'tall' => true
                ],
            ];
        }

        // STATISTIK
        if ($namaMenu === 'STATISTIK') {
            return [
                [
                    'title' => 'Indeks Pembangunan Manusia (IPM) Kabupaten Purworejo',
                    'desc' => 'Deskripsi Indeks Pembangunan Manusia (IPM) berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
                [
                    'title' => 'Jumlah Penduduk Menurut Kecamatan',
                    'desc' => '',
                    'tall' => false
                ],
            ];
        }

        // DATA BARANG DAN JASA
        if ($namaMenu === 'DATA BARANG DAN JASA') {
            return [
                [
                    'title' => 'Rekapitulasi Paket Pengadaan Barang dan Jasa (LPSE)',
                    'desc' => 'Deskripsi Rekapitulasi Paket Pengadaan Barang dan Jasa berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
            ];
        }

        // PENGADUAN
        if ($namaMenu === 'PENGADUAN') {
            return [
                [
                    'title' => 'Statistik Laporan Pengaduan Masyarakat (SP4N-LAPOR!)',
                    'desc' => 'Deskripsi Statistik Laporan Pengaduan Masyarakat berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
            ];
        }

        // DATA LAYANAN PERIJINAN
        if ($namaMenu === 'DATA LAYANAN PERIJINAN') {
            return [
                [
                    'title' => 'Total Izin Terbit Melalui OSS & Perizinan Daerah',
                    'desc' => 'Deskripsi Total Izin Terbit berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
            ];
        }

        // SURAT ELEKTRONIK
        if ($namaMenu === 'SURAT ELEKTRONIK') {
            return [
                [
                    'title' => 'Volume Naskah Dinas Elektronik (SRIKANDI)',
                    'desc' => 'Deskripsi Volume Naskah Dinas Elektronik berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
            ];
        }

        // JDIH
        if ($namaMenu === 'JDIH') {
            return [
                [
                    'title' => 'Koleksi Produk Hukum Daerah Terpublikasi',
                    'desc' => 'Deskripsi Koleksi Produk Hukum Daerah berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
            ];
        }

        // KEPEGAWAIAN
        if ($namaMenu === 'KEPEGAWAIAN') {
            return [
                [
                    'title' => 'Jumlah Aparatur Sipil Negara (ASN) Kabupaten Purworejo',
                    'desc' => 'Deskripsi Jumlah Aparatur Sipil Negara (ASN) berdasarkan data dari aplikasi satudata',
                    'tall' => true
                ],
            ];
        }

        // KARTU DEFAULT UNTUK MENU LAINNYA
        return [
            [
                'title' => 'Data ' . $promotor->menu,

                'desc' => $promotor->deskripsi
                    ?: ('Deskripsi ' . $promotor->menu . ' berdasarkan data dari aplikasi satudata'),

                'tall' => true,
            ]
        ];
    }
}
