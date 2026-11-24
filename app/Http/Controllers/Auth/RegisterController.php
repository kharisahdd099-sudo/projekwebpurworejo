<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    // Menampilkan halaman pendaftaran
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran akun baru
    public function register(Request $request)
    {
        $validated = $request->validate([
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
                'confirmed',
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.max' => 'Username maksimal 100 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // Siapkan data akun baru
        $pengguna = new Pengguna();

        $pengguna->username = $validated['username'];
        $pengguna->password = Hash::make($validated['password']);

        // Gunakan nilai status yang sesuai dengan enum database.
        // Database kamu sebelumnya menggunakan Active/Inactive.
        if (Schema::hasColumn('penggunas', 'status')) {
            $pengguna->status = 'Active';
        }

        // Isi kolom tambahan jika tersedia.
        if (Schema::hasColumn('penggunas', 'pengguna')) {
            $pengguna->pengguna = $validated['username'];
        }

        if (Schema::hasColumn('penggunas', 'aplikasi')) {
            $pengguna->aplikasi = 'Dashboard';
        }

        // Akun pendaftar selalu Pegawai/User, bukan Admin.
        if (Schema::hasColumn('penggunas', 'role')) {
            $pengguna->role = 'pegawai';
        }

        $pengguna->save();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran berhasil. Silakan masuk menggunakan akun baru.'
            );
    }
}
