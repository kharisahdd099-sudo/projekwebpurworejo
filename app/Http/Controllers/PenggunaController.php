<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    // =========================================
    // HELPER CEK HAK AKSES ADMIN
    // =========================================

    private function pastikanAdmin(): void
    {
        $role = strtolower(trim((string) (auth()->user()->role ?? session('role', 'pegawai'))));

        if ($role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk tindakan ini.');
        }
    }


    // =========================================
    // MENAMPILKAN DAFTAR PENGGUNA
    // =========================================

    public function index(Request $request)
    {
        // Mengambil pilihan jumlah data
        $perPage = $request->query('per_page', '10');

        // Pilihan jumlah data yang diperbolehkan
        $pilihanPerPage = ['10', '20', '50', '100', 'all'];

        // Validasi pilihan jumlah data
        if (!in_array((string) $perPage, $pilihanPerPage, true)) {
            $perPage = '10';
        }

        // Query data pengguna
        $query = Pengguna::latest();

        // Jika memilih Semua
        if ($perPage === 'all') {
            $penggunas = $query->get();
        } else {
            // Jika memilih 10, 20, 50, atau 100
            $penggunas = $query
                ->paginate((int) $perPage)
                ->appends($request->except('page'));
        }

        return view('pengguna.index', compact(
            'penggunas',
            'perPage'
        ));
    }


    // =========================================
    // MENAMPILKAN FORM TAMBAH PENGGUNA
    // =========================================

    public function create()
    {
        $this->pastikanAdmin();

        return view('pengguna.create');
    }


    // =========================================
    // MENYIMPAN DATA PENGGUNA
    // =========================================

    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $data = $request->validate([

            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('penggunas', 'username'),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'pengguna' => [
                'required',
                'string',
                'max:255',
            ],

            'aplikasi' => [
                'required',
                Rule::in([
                    'Dashboard',
                    'Promotor',
                    'Setwan',
                    'User Promotor',
                ]),
            ],

            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],

        ], [

            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan.',
            'username.max'      => 'Username maksimal 100 karakter.',

            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',

            'pengguna.required' => 'Nama pengguna wajib diisi.',

            'aplikasi.required' => 'Silakan pilih aplikasi.',
            'aplikasi.in'       => 'Pilihan aplikasi tidak valid.',

            'status.required'   => 'Silakan pilih status.',
            'status.in'         => 'Status harus Active atau Inactive.',

        ]);

        // Password otomatis di-hash oleh cast 'password' => 'hashed' pada Model Pengguna
        // Role otomatis pegawai tanpa perlu dipilih pada form
        $data['role'] = 'pegawai';

        // Simpan data pengguna
        Pengguna::create($data);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }


    // =========================================
    // MENAMPILKAN FORM EDIT PENGGUNA
    // =========================================

    public function edit(Pengguna $pengguna)
    {
        $this->pastikanAdmin();

        return view('pengguna.edit', compact('pengguna'));
    }


    // =========================================
    // MEMPERBARUI DATA PENGGUNA
    // =========================================

    public function update(Request $request, Pengguna $pengguna)
    {
        $this->pastikanAdmin();

        $data = $request->validate([

            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('penggunas', 'username')
                    ->ignore($pengguna->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'pengguna' => [
                'required',
                'string',
                'max:255',
            ],

            'aplikasi' => [
                'required',
                Rule::in([
                    'Dashboard',
                    'Promotor',
                    'Setwan',
                    'User Promotor',
                ]),
            ],

            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],

            // Role tidak wajib dikirim dari form Edit.
            // Jika tidak dikirim, role lama tetap dipertahankan.
            'role' => [
                'sometimes',
                'required',
                Rule::in(['pegawai', 'admin']),
            ],

        ], [

            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan.',
            'username.max'      => 'Username maksimal 100 karakter.',

            'password.min'      => 'Password minimal 8 karakter.',

            'pengguna.required' => 'Nama pengguna wajib diisi.',

            'aplikasi.required' => 'Silakan pilih aplikasi.',
            'aplikasi.in'       => 'Pilihan aplikasi tidak valid.',

            'status.required'   => 'Silakan pilih status.',
            'status.in'         => 'Status harus Active atau Inactive.',

            'role.required'     => 'Role wajib diisi.',
            'role.in'           => 'Role tidak valid.',

        ]);

        // Password hanya diubah jika diisi (otomatis di-hash oleh Model Pengguna)
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Jika role tidak dikirim dari form, pertahankan role lama
        if (!array_key_exists('role', $data)) {
            unset($data['role']);
        }

        // Simpan perubahan
        $pengguna->update($data);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }


    // =========================================
    // MENGHAPUS DATA PENGGUNA
    // =========================================

    public function destroy(Pengguna $pengguna)
    {
        $this->pastikanAdmin();

        // Mencegah akun yang sedang login menghapus dirinya sendiri
        if (auth()->check() && auth()->id() === $pengguna->id) {
            return redirect()
                ->route('pengguna.index')
                ->withErrors(['hapus' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $pengguna->delete();

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil dihapus.');
    }
}