<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OTPController extends Controller
{
    public function verify(Request $request)
    {
        // 1. Validasi input harus persis 6 angka
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ]);

        // Ambil data user yang sedang login saat ini
        $user = Auth::user();

        // 2. Cocokkan OTP yang diketik dengan yang ada di database (Tabel Users)
        // dan pastikan waktu saat ini belum melewati batas kedaluwarsa
        if ($user->otp_code === $request->otp && $user->otp_expires_at > now()) {
            
            // ==========================================
            // JIKA BENAR: Update user menjadi terverifikasi
            // ==========================================
            $user->email_verified_at = now();
            
            // Hapus kode OTP dari database agar bersih dan aman (tidak bisa dipakai lagi)
            $user->otp_code = null;
            $user->otp_expires_at = null;
            $user->save();

            return redirect()->route('dashboard')->with('success', 'Email berhasil diverifikasi! Selamat datang di SIMBA IKM.');
        }

        // ==========================================
        // JIKA SALAH ATAU KADALUWARSA
        // ==========================================
        return back()->with('error', 'Kode verifikasi salah atau sudah kedaluwarsa. Silakan periksa kembali atau kirim ulang kode.');
    }
}