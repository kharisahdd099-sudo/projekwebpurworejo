<?php

namespace App\Http\Controllers;

use App\Models\Subkategori;
use App\Models\Kategori;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubkategoriController extends Controller
{
    public function index()
    {
        $subkategoris = Subkategori::with('kategori')
            ->orderBy('id', 'desc')
            ->get();

        return view('subkategori.index', compact('subkategoris'));
    }

    public function show($id)
    {
        $selectedKategori = Kategori::findOrFail($id);

        $subkategoris = Subkategori::with('kategori')
            ->where('kategori_id', $selectedKategori->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('subkategori.index', compact('subkategoris', 'selectedKategori'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $penggunas = Pengguna::all();

        return view('subkategori.create', compact(
            'kategoris',
            'penggunas'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengguna' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'order' => ['required', 'integer', 'min:1'],
            'nama_subkategori' => ['required', 'string', 'max:255'],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ]);

        Subkategori::create($validated);

        return redirect()
            ->back()
            ->with('success', 'Subkategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $subkategori = Subkategori::findOrFail($id);
        $kategori = Kategori::all();
        $penggunas = Pengguna::all();

        return view('subkategori.edit', compact(
            'subkategori',
            'kategori',
            'penggunas'
        ));
    }

    public function update(Request $request, $id)
    {
        $subkategori = Subkategori::findOrFail($id);

        $validated = $request->validate([
            'pengguna' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'order' => ['required', 'integer', 'min:1'],
            'nama_subkategori' => ['required', 'string', 'max:255'],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
        ]);

        $subkategori->update($validated);

        return redirect()
            ->route('subkategori.index')
            ->with('success', 'Subkategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $subkategori = Subkategori::findOrFail($id);
        $subkategori->delete();

        return redirect()
            ->back()
            ->with('success', 'Subkategori berhasil dihapus.');
    }
}