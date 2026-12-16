<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class LoginController extends Controller
{
    // MENAMPILKAN HALAMAN LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:pegawai,admin',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'role.required' => 'Silakan pilih jenis pengguna.',
        ]);

        $username = trim($validated['username']);
        $password = $validated['password'];
        $role = strtolower(trim($validated['role']));

        // Cari akun berdasarkan username
        $pengguna = Pengguna::where('username', $username)->first();

        // Periksa akun
        if (!$pengguna) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors([
                    'username' => 'Username atau password tidak sesuai.',
                ]);
        }

        // Periksa role
        $roleDatabase = strtolower(trim(
            (string) ($pengguna->role ?? '')
        ));

        if ($roleDatabase !== $role) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors([
                    'username' => 'Jenis pengguna tidak sesuai.',
                ]);
        }

        // Periksa status akun
        $status = strtolower(trim(
            (string) ($pengguna->status ?? '')
        ));

        if (!in_array($status, ['active', 'aktif'])) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors([
                    'username' => 'Akun tidak aktif.',
                ]);
        }

        // Periksa password
        if (!Hash::check($password, $pengguna->password)) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->withErrors([
                    'username' => 'Username atau password tidak sesuai.',
                ]);
        }

        // LOGIN BERHASIL
        Auth::login($pengguna, $request->boolean('remember'));

        // Perbarui session
        $request->session()->regenerate();

        $request->session()->put('role', $roleDatabase);

        // ARAHKAN KE HALAMAN TUJUAN ATAU SESUAI ROLE
        if ($roleDatabase === 'admin') {
            return redirect()
                ->intended(route('admin.index'))
                ->with(
                    'success',
                    'Selamat datang di halaman Admin Sistem.'
                );
        }

        return redirect()
            ->intended(route('dashboard'))
            ->with(
                'success',
                'Selamat datang di Dashboard e-Government Purworejo.'
            );
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
