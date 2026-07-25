<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data pengguna beserta relasinya sekaligus (Eager Loading)
        // Ini mencegah database dipanggil berulang-ulang
        $user = Auth::user()->load(['profile', 'submissions']);

        // 2. Cek kelengkapan profil (Pemicu Modal)
        $needsProfileCompletion = ($user->profile == null);

        // 3. Logika Progress Bar yang diperbaiki urutannya
        if ($needsProfileCompletion) {
            // Belum isi profil sama sekali
            $progressPercent = 33;
            $progressText = "Langkah 2: Lengkapi Profil Anda Terlebih Dahulu";
        } else {
            // Profil sudah ada, tapi belum ajukan pengajuan (Submission)
            $progressPercent = 66;
            $progressText = "Langkah 3: Silakan Pilih Kategori dan Ajukan Pendaftaran IKM";

            // Jika sudah memiliki minimal satu pengajuan
            if ($user->submissions->count() > 0) {
                $progressPercent = 100;
                $progressText = "Luar Biasa! Semua langkah pendaftaran telah selesai.";
            }
        }

        // ========================================================
        // TAMBAHKAN BARIS INI: Menghitung jumlah pengajuan user
        // ========================================================
        $totalPengajuan = $user->submissions->count();

        // 4. Kirim ke View dashboard
        return view('dashboard', [
            'needsProfileCompletion' => $needsProfileCompletion,
            'progressPercent' => $progressPercent,
            'progressText'    => $progressText,
            
            // TAMBAHKAN BARIS INI: Kirim variabelnya ke blade
            'totalPengajuan'  => $totalPengajuan, 
        ]);
    }
}