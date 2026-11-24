<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $perPage = request('per_page', '10');

        if ($perPage === 'all') {
            $kategoris = Kategori::latest()->get();
        } else {
            $perPage = in_array((int) $perPage, [10, 20, 50, 100])
                ? (int) $perPage
                : 10;

            $kategoris = Kategori::latest()->paginate($perPage);
        }

        return view('Kategori.index', compact('kategoris', 'perPage'));
    }

    public function create()
    {
        return view('Kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'aplikasi' => 'nullable|string|max:100',
            'order' => 'required|integer|min:1',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'status' => 'required|in:Active,Inactive',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'order.required' => 'Order wajib diisi.',
            'order.integer' => 'Order harus berupa angka.',
            'icon.image' => 'File icon harus berupa gambar.',
            'icon.max' => 'Ukuran icon maksimal 2 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        if ($request->hasFile('icon')) {
            $validated['icon'] = $request->file('icon')
                ->store('kategori', 'public');
        } else {
            $validated['icon'] = null;
        }

        Kategori::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Request $request, $id)
    {
        $selectedPengguna = Pengguna::findOrFail($id);

        $perPage = $request->input('per_page', '10');

        $query = Kategori::where('aplikasi', $selectedPengguna->pengguna)->latest();

        if ($perPage === 'all') {
            $kategoris = $query->get();
        } else {
            $perPage = in_array((int) $perPage, [10, 20, 50, 100])
                ? (int) $perPage
                : 10;

            $kategoris = $query->paginate($perPage);
        }

        return view('Kategori.index', compact('kategoris', 'perPage', 'selectedPengguna'));
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('Kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'aplikasi' => 'nullable|string|max:100',
            'order' => 'required|integer|min:1',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'status' => 'required|in:Active,Inactive',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'order.required' => 'Order wajib diisi.',
            'order.integer' => 'Order harus berupa angka.',
            'icon.image' => 'File icon harus berupa gambar.',
            'icon.max' => 'Ukuran icon maksimal 2 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        if ($request->hasFile('icon')) {
            if ($kategori->icon) {
                Storage::disk('public')->delete($kategori->icon);
            }

            $validated['icon'] = $request->file('icon')
                ->store('kategori', 'public');
        } else {
            unset($validated['icon']);
        }

        $kategori->update($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        if ($kategori->icon) {
            Storage::disk('public')->delete($kategori->icon);
        }

        $kategori->delete();

        return redirect()
            ->back()
            ->with('success', 'Kategori berhasil dihapus.');
    }
}