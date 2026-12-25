<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan form login admin.
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Proses login. Akun admin hanya satu, jadi emailnya diambil dari config.
     */
    public function login(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $berhasil = Auth::attempt([
            'email' => config('garcep.admin_email'),
            'password' => $request->password,
        ]);

        if (! $berhasil) {
            return back()->withErrors(['password' => 'Kata sandi salah.']);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * Keluar dan hapus session.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
