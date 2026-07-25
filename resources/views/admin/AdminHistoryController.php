<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;

class AdminHistoryController extends Controller
{
    /**
     * Menampilkan semua riwayat pengajuan (filter status).
     */
    public function index(Request $request)
    {
        // Query dasar: Ambil semua pengajuan + relasi user & detail
        $query = Submission::with(['user.profile', 'businessDetail']);

        // --- LOGIKA FILTER ---
        
        // 1. Filter Pencarian (Nama Usaha / Pemilik / ID)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%$search%")
                  ->orWhereHas('businessDetail', function($b) use ($search) {
                      $b->where('business_name', 'like', "%$search%");
                  })
                  ->orWhereHas('user.profile', function($u) use ($search) {
                      $u->where('nama_lengkap', 'like', "%$search%");
                  });
            });
        }

        // 2. Filter Status
        if ($request->has('status') && $request->status != 'Semua Status') {
            $query->where('status', $request->status);
        }
        
        // 3. Filter Kategori
        if ($request->has('kategori') && $request->kategori != 'Kategori Usaha') {
            $query->whereHas('businessDetail', function($q) use ($request) {
                $q->where('business_category', $request->kategori);
            });
        }

        // 4. Filter Tanggal
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Urutkan dari yang terbaru & Pagination
        $submissions = $query->latest()->paginate(10);

        return view('admin.histori', compact('submissions'));
    }
}