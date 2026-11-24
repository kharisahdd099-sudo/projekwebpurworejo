<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Memastikan hanya Admin Sistem yang dapat mengelola Admin
    private function pastikanAdmin(): void
    {
        if (!auth()->check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        $role = strtolower(trim(
            (string) (auth()->user()->role ?? session('role', ''))
        ));

        if ($role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengubah data.');
        }
    }

    // MENAMPILKAN DATA ADMIN
    public function index()
    {
        $this->pastikanAdmin();

        $admins = Admin::orderBy('id', 'asc')->get();

        return view('admin.index', compact('admins'));
    }

    // FORM TAMBAH ADMIN
    public function create()
    {
        $this->pastikanAdmin();

        return view('admin.create');
    }

    // MENAMBAHKAN ADMIN SEKALIGUS MEMBUAT AKUN LOGIN
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:100',
                'unique:admins,username',
                'unique:penggunas,username',
            ],

            'nama' => [
                'required',
                'string',
                'max:150',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'nama.required' => 'Nama Admin wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Simpan kedua tabel dalam satu transaksi
        DB::transaction(function () use ($validated) {

            // 1. Simpan data Admin
            Admin::create([
                'username' => $validated['username'],
                'nama' => $validated['nama'],
                'password' => Hash::make($validated['password']),
            ]);

            // 2. Buat akun login pada tabel penggunas
            Pengguna::create([
                'username' => $validated['username'],
                'pengguna' => $validated['nama'],
                'password' => Hash::make($validated['password']),
                'aplikasi' => 'Dashboard',
                'status' => 'Active',
                'role' => 'admin',
            ]);
        });

        return redirect()
            ->route('admin.index')
            ->with(
                'success',
                'Admin berhasil ditambahkan. Akun sudah dapat digunakan untuk login.'
            );
    }

    // FORM EDIT ADMIN
    public function edit($id)
    {
        $this->pastikanAdmin();

        $admin = Admin::findOrFail($id);

        return view('admin.edit', compact('admin'));
    }

    // MEMPERBARUI DATA ADMIN DAN AKUN LOGIN
    public function update(Request $request, $id)
    {
        $this->pastikanAdmin();

        $admin = Admin::findOrFail($id);

        $akunLogin = Pengguna::where(
            'username',
            $admin->username
        )->where('role', 'admin')->first();

        // Validasi username
        $usernameRules = [
            'required',
            'string',
            'max:100',
            Rule::unique('admins', 'username')->ignore($admin->id),
        ];

        if ($akunLogin) {
            $usernameRules[] = Rule::unique('penggunas', 'username')
                ->ignore($akunLogin->id);
        } else {
            $usernameRules[] = Rule::unique('penggunas', 'username');
        }

        $validated = $request->validate([
            'username' => $usernameRules,

            'nama' => [
                'required',
                'string',
                'max:150',
            ],

            'password' => [
                $akunLogin ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'nama.required' => 'Nama Admin wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        DB::transaction(function () use (
            $admin,
            $akunLogin,
            $validated
        ) {

            // Data Admin
            $dataAdmin = [
                'username' => $validated['username'],
                'nama' => $validated['nama'],
            ];

            if (!empty($validated['password'])) {
                $dataAdmin['password'] = Hash::make(
                    $validated['password']
                );
            }

            $admin->update($dataAdmin);

            // Data akun login
            $dataLogin = [
                'username' => $validated['username'],
                'pengguna' => $validated['nama'],
                'aplikasi' => 'Dashboard',
                'status' => 'Active',
                'role' => 'admin',
            ];

            if (!empty($validated['password'])) {
                $dataLogin['password'] = Hash::make(
                    $validated['password']
                );
            }

            if ($akunLogin) {

                $akunLogin->update($dataLogin);

            } else {

                $dataLogin['password'] = Hash::make(
                    $validated['password']
                );

                Pengguna::create($dataLogin);
            }
        });

        return redirect()
            ->route('admin.index')
            ->with(
                'success',
                'Data Admin dan akun login berhasil diperbarui.'
            );
    }

    // MENGHAPUS ADMIN DAN AKUN LOGIN
    public function destroy($id)
    {
        $this->pastikanAdmin();

        $admin = Admin::findOrFail($id);

        DB::transaction(function () use ($admin) {

            // Hapus akun login Admin
            Pengguna::where('username', $admin->username)
                ->where('role', 'admin')
                ->delete();

            // Hapus data Admin
            $admin->delete();
        });

        return redirect()
            ->route('admin.index')
            ->with(
                'success',
                'Data Admin dan akun login berhasil dihapus.'
            );
    }
}
