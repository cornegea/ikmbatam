<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Menampilkan Dashboard Utama Admin
     */
    public function index()
    {
        // Menghitung statistik untuk card di dashboard
        $stats = [
            'total_ikm' => User::where('role', 'pelaku_ikm')->count(),
            'pending'   => Submission::where('status', 'Menunggu Verifikasi')->count(),
            'fisik'     => Submission::where('status', 'Disetujui Online')->count(),
            'final'     => Submission::where('status', 'Tervalidasi Final')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Menampilkan Daftar Akun Pelaku IKM (Manajemen Pengguna)
     */
    public function userIndex()
    {
        $users = User::where('role', 'pelaku_ikm')
                    ->with('profile')
                    ->latest()
                    ->paginate(10);

        return view('admin.users_index', compact('users'));
    }

    /**
     * Halaman Database IKM Final (Sudah Lolos Verifikasi)
     */
    public function databaseIkm(Request $request)
    {
        $query = Submission::where('status', 'Tervalidasi Final')
                    ->with('businessDetail');

        if ($request->search) {
            $query->whereHas('businessDetail', function($q) use ($request) {
                $q->where('business_name', 'like', '%' . $request->search . '%')
                  ->orWhere('nib', 'like', '%' . $request->search . '%');
            });
        }

        $submissions = $query->latest()->paginate(10);

        return view('admin.database_ikm', compact('submissions'));
    }

    /**
     * INI FUNGSI BARU: Menampilkan profil detail pelaku IKM
     * Dipanggil saat klik link "Akun" di halaman pengajuan
     */
    public function userShow($id)
    {
        // Mengambil data user beserta profilnya
        $user = User::with('profile')->findOrFail($id);
        
        // Membuka file resources/views/admin/show.blade.php
        return view('admin.show', compact('user'));
    }
}