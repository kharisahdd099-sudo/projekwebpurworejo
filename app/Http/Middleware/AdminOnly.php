<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Ambil akun yang sedang login
        $user = Auth::user();

        // Ambil role dari database
        $role = strtolower(trim((string) ($user->role ?? '')));

        // Periksa session jika role di database kosong
        if ($role === '') {
            $role = strtolower(trim((string) session('role', '')));
        }

        // Hanya admin yang boleh mengelola data
        if ($role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengelola data.');
        }

        return $next($request);
    }
}