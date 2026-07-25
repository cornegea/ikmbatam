<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; // Untuk mengirim email
use App\Mail\OtpMail; // Memanggil template email OTP yang Anda buat

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // ========================================================
        // 1. LOGIKA PENGHAPUSAN AKUN MANGKRAK (Belum Verifikasi)
        // ========================================================
        $unverifiedUser = User::where('email', $request->email)
                              ->whereNull('email_verified_at')
                              ->first();

        if ($unverifiedUser) {
            $unverifiedUser->delete();
        }

        // ========================================================
        // 2. VALIDASI DATA
        // ========================================================
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
            // 'terms'    => 'accepted', // Buka komentar ini jika Anda jadi memakai checkbox Syarat & Ketentuan
        ], [
            'username.required' => 'Nama pengguna wajib diisi.',
            'username.unique'   => 'Nama pengguna ini sudah terdaftar.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email ini sudah terdaftar dan aktif.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal harus 8 karakter.',
            'password.confirmed'=> 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // ========================================================
        // 3. BUAT PENGGUNA BARU
        // ========================================================
        $user = User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pelaku_ikm', // Sesuai dengan kode Anda
        ]);

        // ========================================================
        // 4. GENERATE 6 DIGIT OTP & KIRIM EMAIL
        // (Ini menggantikan baris: event(new Registered($user));)
        // ========================================================
        $otp = rand(100000, 999999);
        
        // Simpan ke tabel users (Pastikan Anda sudah membuat kolom otp_code dan otp_expires_at di database)
        $user->otp_code = $otp;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        // Kirim email
        Mail::to($user->email)->send(new OtpMail($otp));

        // ========================================================
        // 5. LOGIN OTOMATIS & LEMPAR KE HALAMAN VERIFIKASI
        // ========================================================
        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}