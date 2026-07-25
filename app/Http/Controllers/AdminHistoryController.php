<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use RealRashid\SweetAlert\Facades\Alert; // Opsional jika pakai SweetAlert

class AdminHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Submission::with(['businessDetail', 'user.profile']);

        // Filter Pencarian (ID, Nama Usaha, Pemilik)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('businessDetail', function($sq) use ($search) {
                      $sq->where('business_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user.profile', function($sq) use ($search) {
                      $sq->where('nama_lengkap', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Status
        if ($request->filled('status') && $request->status != 'Semua Status') {
            $query->where('status', $request->status);
        }

        // Filter Kategori
        if ($request->filled('kategori') && $request->kategori != 'Kategori Usaha') {
            $query->whereHas('businessDetail', function($q) use ($request) {
                $q->where('business_category', $request->kategori);
            });
        }

        // Filter Rentang Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $submissions = $query->latest()->paginate(10);

        return view('admin.histori', compact('submissions'));
    }

    // Menghapus satu data histori
    public function destroy($id)
    {
        $submission = Submission::findOrFail($id);
        $submission->delete();

        return back()->with('success', 'Histori pengajuan berhasil dihapus.');
    }

    // Menghapus semua data histori (Clear All)
    public function clearAll()
    {
        Submission::truncate(); // Hati-hati: ini menghapus SEMUA data di tabel submissions
        return back()->with('success', 'Semua histori berhasil dibersihkan.');
    }
}