<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;

class AdminTerverifikasiController extends Controller
{
    /**
     * Menampilkan daftar IKM yang sudah disetujui online (Menunggu Validasi Fisik).
     */
    public function index()
    {
        $submissions = Submission::with(['user.profile', 'businessDetail'])
                        ->where('status', 'Disetujui Online')
                        ->latest()
                        ->get();

        return view('admin.dataterverifikasi', compact('submissions'));
    }

    /**
     * Proses Konfirmasi Final (Validasi Fisik Selesai).
     * Mengubah status menjadi 'Tervalidasi Final'.
     */
    public function confirm($id)
    {
        $submission = Submission::findOrFail($id);
        
        // Ubah status jadi Final
        $submission->status = 'Tervalidasi Final';
        $submission->save();

        return back()->with('success', 'Validasi fisik berhasil! Data IKM telah masuk ke Database Final.');
    }
}