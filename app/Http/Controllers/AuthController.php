<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Memproses login pengguna
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang kamu masukkan salah.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Pengunjung tidak diperbolehkan masuk dashboard pengelola
        if (!in_array($user->role, [
            'admin',
            'bendahara',
            'ketua_dkm',
        ], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akun ini tidak memiliki akses pengelola.',
                ]);
        }

        // Pengalihan berdasarkan role
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'bendahara' => redirect()->route('bendahara.dashboard'),
            'ketua_dkm' => redirect()->route('ketua.dashboard'),
        };
    }

    // Proses logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil keluar dari sistem.');
    }
}