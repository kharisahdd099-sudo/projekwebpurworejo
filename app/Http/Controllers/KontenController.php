<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use App\Models\Konten;
use App\Models\Kategori;
use App\Models\Subkategori;
use App\Models\Pengguna;

class KontenController extends Controller
{
    public function fetchKontendata($id)
    {
        $item = DB::table('konten_datas')->where('id', $id)->first();

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.',
            ], 404);
        }

        try {
            $response = Http::timeout(10)->get($item->url);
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

    public function index()
    {
        $kontens = Konten::with([
            'datapengguna',
            'kategori',
            'subkategori'
        ])->orderBy('id', 'asc')->get();

        return view('konten.index', compact('kontens'));
    }

    public function show($id)
    {
        $selectedSubkategori = Subkategori::with('kategori')->findOrFail($id);

        $kontens = Konten::with([
            'datapengguna',
            'kategori',
            'subkategori'
        ])
            ->where('subkategori_id', $selectedSubkategori->id)
            ->orderBy('id', 'asc')
            ->get();

        return view('konten.index', compact('kontens', 'selectedSubkategori'));
    }

    public function preview($id)
    {
        $konten = Konten::findOrFail($id);

        // Tambah jumlah kunjungan
        $konten->increment('hit');

        $url = trim((string) ($konten->deskripsi ?? ''));

        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $targetUrl = $url;
        } elseif (str_starts_with($url, '/')) {
            $targetUrl = url($url);
        } else {
            $targetUrl = route('webpromotor.dashboard');
        }

        return redirect()->away($targetUrl);
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('id', 'desc')->get();
        $subkategoris = Subkategori::orderBy('id', 'desc')->get();
        $penggunas = Pengguna::orderBy('id', 'asc')->get();

        return view('konten.create', compact(
            'kategoris',
            'subkategoris',
            'penggunas'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengguna_id' => 'required|exists:penggunas,id',
            'kategori_id' => 'required|exists:kategori,id',
            'subkategori_id' => 'required|exists:subkategoris,id',
            'order' => 'required|integer|min:0',
            'nama_konten' => 'required|string|max:255',
            'konten' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'hit' => 'nullable|integer|min:0',
            'status' => 'required|in:Active,Inactive',
        ], [
            'pengguna_id.required' => 'Pengguna wajib dipilih.',
            'pengguna_id.exists' => 'Pengguna yang dipilih tidak ditemukan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'subkategori_id.required' => 'Subkategori wajib dipilih.',
            'subkategori_id.exists' => 'Subkategori yang dipilih tidak ditemukan.',
            'order.required' => 'Order wajib diisi.',
            'nama_konten.required' => 'Nama konten wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Active atau Inactive.',
        ]);

        $validated['hit'] = $validated['hit'] ?? 0;

        Konten::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Konten $konten)
    {
        $konten->load([
            'datapengguna',
            'kategori',
            'subkategori',
        ]);

        $kategoris = Kategori::orderBy('id', 'desc')->get();
        $subkategoris = Subkategori::orderBy('id', 'desc')->get();
        $penggunas = Pengguna::orderBy('id', 'asc')->get();

        return view('konten.edit', compact(
            'konten',
            'kategoris',
            'subkategoris',
            'penggunas'
        ));
    }

    public function update(Request $request, Konten $konten)
    {
        if ($request->input('from_preview') === '1') {
            $validated = $request->validate([
                'nama_konten' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
            ], [
                'nama_konten.required' => 'Nama konten wajib diisi.',
            ]);

            $konten->update($validated);

            return redirect()
                ->route('konten.preview', $konten->id)
                ->with('success', 'Konten berhasil diperbarui.');
        }

        $validated = $request->validate([
            'pengguna_id' => 'required|exists:penggunas,id',
            'kategori_id' => 'required|exists:kategori,id',
            'subkategori_id' => 'required|exists:subkategoris,id',
            'order' => 'required|integer|min:0',
            'nama_konten' => 'required|string|max:255',
            'konten' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'hit' => 'nullable|integer|min:0',
            'status' => 'required|in:Active,Inactive',
        ], [
            'pengguna_id.required' => 'Pengguna wajib dipilih.',
            'pengguna_id.exists' => 'Pengguna yang dipilih tidak ditemukan.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'subkategori_id.required' => 'Subkategori wajib dipilih.',
            'subkategori_id.exists' => 'Subkategori yang dipilih tidak ditemukan.',
            'order.required' => 'Order wajib diisi.',
            'nama_konten.required' => 'Nama konten wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Active atau Inactive.',
        ]);

        $validated['hit'] = $validated['hit'] ?? 0;

        $konten->update($validated);

        return redirect()
            ->route('konten.index')
            ->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Konten $konten)
    {
        $konten->delete();

        return redirect()
            ->back()
            ->with('success', 'Konten berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN DETAIL KONTEN (KONTEN DATA / ENDPOINT API)
    |--------------------------------------------------------------------------
    */

    public function kontendata($id)
    {
        $konten = Konten::with([
            'datapengguna',
            'kategori',
            'subkategori',
        ])->findOrFail($id);

        $kontendatas = DB::table('konten_datas')
            ->where('konten_id', $konten->id)
            ->orderBy('order', 'asc')
            ->get();

        return view('konten.kontendata', compact('konten', 'kontendatas'));
    }

    public function storeKontendata(Request $request, $id)
    {
        $validated = $request->validate([
            'order'     => 'required|integer|min:1',
            'tipe'      => 'required|string|max:100',
            'height'    => 'nullable|integer|min:50',
            'url'       => 'required|string',
            'col'       => 'required|integer|min:1|max:12',
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status'    => 'required|in:Active,Inactive',
        ], [
            'order.required' => 'Order wajib diisi.',
            'tipe.required'  => 'Tipe wajib dipilih.',
            'url.required'   => 'URL wajib diisi.',
            'col.required'   => 'Lebar kolom wajib diisi.',
            'nama.required'  => 'Nama wajib diisi.',
        ]);

        $insertData = [
            'konten_id'  => $id,
            'order'      => $validated['order'],
            'tipe'       => $validated['tipe'],
            'url'        => $validated['url'],
            'col'        => $validated['col'],
            'nama'       => $validated['nama'],
            'deskripsi'  => $validated['deskripsi'] ?? null,
            'status'     => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('konten_datas', 'height')) {
            $insertData['height'] = $validated['tipe'] === 'Frame'
                ? ($validated['height'] ?? 580)
                : null;
        }

        DB::table('konten_datas')->insert($insertData);

        return redirect()
            ->back()
            ->with('success', 'Data endpoint berhasil ditambahkan.');
    }

    public function updateKontendata(Request $request, $item)
    {
        $validated = $request->validate([
            'order'     => 'required|integer|min:1',
            'tipe'      => 'required|string|max:100',
            'height'    => 'nullable|integer|min:50',
            'url'       => 'required|string',
            'col'       => 'required|integer|min:1|max:12',
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status'    => 'required|in:Active,Inactive',
        ], [
            'order.required' => 'Order wajib diisi.',
            'tipe.required'  => 'Tipe wajib dipilih.',
            'url.required'   => 'URL wajib diisi.',
            'col.required'   => 'Lebar kolom wajib diisi.',
            'nama.required'  => 'Nama wajib diisi.',
        ]);

        $updateData = [
            'order'      => $validated['order'],
            'tipe'       => $validated['tipe'],
            'url'        => $validated['url'],
            'col'        => $validated['col'],
            'nama'       => $validated['nama'],
            'deskripsi'  => $validated['deskripsi'] ?? null,
            'status'     => $validated['status'],
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('konten_datas', 'height')) {
            $updateData['height'] = $validated['tipe'] === 'Frame'
                ? ($validated['height'] ?? 580)
                : null;
        }

        DB::table('konten_datas')
            ->where('id', $item)
            ->update($updateData);

        return redirect()
            ->back()
            ->with('success', 'Data endpoint berhasil diperbarui.');
    }

    public function destroyKontendata($item)
    {
        DB::table('konten_datas')->where('id', $item)->delete();

        return redirect()
            ->back()
            ->with('success', 'Data endpoint berhasil dihapus.');
    }
}