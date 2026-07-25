<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class LoginController extends Controller
{
    /**
     * Menampilkan halaman formulir login.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Menangani percobaan login.
     */
    public function store(Request $request)
    {
        // 1. Validasi data (pastikan email & password diisi)
        $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required',
            ],
            // Pesan Error Bahasa Indonesia
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        // 2. Siapkan data untuk dicocokkan
        $credentials = $request->only('email', 'password');

        // ========================================================
        // 3. Coba lakukan login (DENGAN FITUR REMEMBER ME AKTIF)
        // Parameter 'true' di bawah ini berfungsi agar sesi tidak hilang saat tab ditutup
        // ========================================================
        if (Auth::attempt($credentials, true)) {
            
            // Jika BERHASIL:
            $request->session()->regenerate(); // Regenerate session (keamanan)
            
            // Cek role. Jika 'admin', lempar ke dashboard admin
            if (Auth::user()->role == 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }
            
            // Jika bukan admin (berarti 'ikm'), lempar ke dashboard ikm
            return redirect()->intended(route('dashboard'));
        }

        // 4. Jika GAGAL:
        // Kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau Kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }
}