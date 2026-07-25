<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Response;

class AdminDatabaseController extends Controller
{
    /**
     * Menampilkan Database IKM Final dengan Fitur Filter dan Pencarian.
     */
    public function index(Request $request)
    {
        $query = $this->applyFilters($request);
        
        // Ambil data dengan pagination
        $submissions = $query->latest()->paginate(10);

        return view('admin.databaseikm', compact('submissions'));
    }

    /**
     * Fitur Ekspor ke CSV berdasarkan filter yang sedang aktif.
     */
   public function export(Request $request)
{
    $data = $this->applyFilters($request)->get();

    // Gunakan ekstensi .xls agar Excel mengenalinya sebagai tabel
    $fileName = 'database_ikm_batam_' . date('Ymd_His') . '.xls';
    
    $headers = [
        "Content-type"        => "application/vnd.ms-excel",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function() use($data) {
        $file = fopen('php://output', 'w');
        
        // Membuat struktur tabel HTML agar Excel otomatis membuat kolom & baris rapi
        echo "
        <table border='1'>
            <thead>
                <tr style='background-color: #198754; color: white; font-weight: bold;'>
                    <th>NIB</th>
                    <th>Nama Usaha</th>
                    <th>Kategori</th>
                    <th>Kecamatan</th>
                    <th>Pemilik</th>
                    <th>Kontak</th>
                </tr>
            </thead>
            <tbody>";

        foreach ($data as $row) {
            $d = $row->businessDetail;
            $addr = $d->address_data ?? [];
            $permits = $d->permit_data ?? [];
            $nib = $d->nib ?? ($permits['nomor'][0] ?? '-');

            echo "
                <tr>
                    <td>'{$nib}</td> {{-- Tanda petik satu agar angka NIB tidak berubah format --}}
                    <td>" . strtoupper($d->business_name) . "</td>
                    <td>" . strtoupper($d->business_category) . "</td>
                    <td>" . ($addr['kecamatan'] ?? '-') . "</td>
                    <td>" . ucwords($d->owner_name) . "</td>
                    <td>'{$d->contact}</td>
                </tr>";
        }

        echo "
            </tbody>
        </table>";
        
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    /**
     * Helper Private Function agar logika Filter Index dan Export selalu SAMA.
     */
    private function applyFilters(Request $request)
    {
        $query = Submission::with(['businessDetail', 'user'])
                            ->where('status', 'Tervalidasi Final');

        // 1. Fitur Pencarian (Nama Usaha, Pemilik, atau NIB di permit_data)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('businessDetail', function($q) use ($search) {
                $q->where(function($sub) use ($search) {
                    $sub->where('business_name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('permit_data', 'like', "%{$search}%");
                });
            });
        }

        // 2. Filter Kecamatan (Menggunakan LIKE pada address_data)
        if ($request->filled('kecamatan')) {
            $kecamatan = $request->kecamatan;
            $query->whereHas('businessDetail', function($q) use ($kecamatan) {
                $q->where('address_data', 'like', '%' . $kecamatan . '%');
            });
        }

        // 3. Filter Kategori Usaha
        if ($request->filled('kategori')) {
            $kategori = $request->kategori;
            $query->whereHas('businessDetail', function($q) use ($kategori) {
                $q->where('business_category', $kategori);
            });
        }

        return $query;
    }
}