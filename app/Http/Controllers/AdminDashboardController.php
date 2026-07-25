<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // =======================================================
        // 1. DATA UNTUK STATISTIK KARTU (CARD)
        // =======================================================
        $totalMenunggu = Submission::where('status', 'Menunggu Verifikasi')->count();
        $totalDisetujui = Submission::where('status', 'Disetujui Online')->count();
        $totalFinal = Submission::where('status', 'Tervalidasi Final')->count();
        
        // Menghitung jumlah User yang memiliki role 'Pelaku IKM' 
        // (menghitung semua user kecuali admin)
        $totalUser = User::where('role', '!=', 'admin')->count();


        // =======================================================
        // 2. DATA UNTUK GRAFIK BAR (KATEGORI) - HANYA STATUS FINAL
        // =======================================================
        
        // Fungsi pembantu untuk memetakan kategori lama ke kategori baru
        $getMappedCategory = function($cat) {
            $cat = strtolower(trim($cat));
            if (in_array($cat, ['agro', 'pangan-olahan', 'pangan olahan'])) return 'agro';
            if (in_array($cat, ['kimia-farmasi', 'kimia & farmasi'])) return 'kimia-farmasi';
            if (in_array($cat, ['lmea', 'jasa-aneka', 'jasa aneka'])) return 'lmea';
            if (in_array($cat, ['tekstil-kerajinan', 'kerajinan'])) return 'tekstil-kerajinan';
            return $cat; // untuk 'aneka'
        };

        // Ambil data hanya yang berstatus 'Tervalidasi Final'
        $submissions = Submission::join('business_details', 'submissions.id', '=', 'business_details.submission_id')
            ->where('submissions.status', 'Tervalidasi Final') // Filter Utama
            ->whereNotNull('business_details.business_category')
            ->get();

        $kategoriData = [
            'agro' => 0,
            'kimia-farmasi' => 0,
            'lmea' => 0,
            'tekstil-kerajinan' => 0,
            'aneka' => 0
        ];

        foreach ($submissions as $sub) {
            $mapped = $getMappedCategory($sub->business_category);
            if (array_key_exists($mapped, $kategoriData)) {
                $kategoriData[$mapped]++;
            }
        }

        $kategoriLabels = ['AGRO', 'KIMIA & FARMASI', 'LMEA', 'TEKSTIL & KERAJINAN', 'ANEKA'];
        $kategoriValues = [
            $kategoriData['agro'],
            $kategoriData['kimia-farmasi'],
            $kategoriData['lmea'],
            $kategoriData['tekstil-kerajinan'],
            $kategoriData['aneka']
        ];


        // =======================================================
        // 3. DATA UNTUK GRAFIK DOUGHNUT (KECAMATAN)
        // =======================================================
        // Data alamat disimpan dalam format JSON di kolom address_data 
        $kecamatanData = Submission::join('business_details', 'submissions.id', '=', 'business_details.submission_id')
            ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(business_details.address_data, '$.kecamatan')) as kecamatan, count(*) as total")
            ->whereNotNull('business_details.address_data')
            ->groupBy('kecamatan')
            ->get();

        $kecamatanLabels = [];
        $kecamatanValues = [];

        // Memfilter baris yang "kecamatan"-nya null atau kosong agar grafik tidak rusak
        foreach ($kecamatanData as $data) {
            if (!empty($data->kecamatan) && $data->kecamatan != 'null') {
                $kecamatanLabels[] = strtoupper($data->kecamatan);
                $kecamatanValues[] = $data->total;
            }
        }

        // Jika data kecamatan masih kosong total, beri data 'dummy' agar grafik bulat tetap tampil
        if (empty($kecamatanLabels)) {
            $kecamatanLabels = ['Belum Ada Data'];
            $kecamatanValues = [1];
        }


        // =======================================================
        // 4. MENGIRIM DATA KE VIEW
        // =======================================================
        return view('admin.dashboard', compact(
            'totalMenunggu',
            'totalDisetujui',
            'totalFinal',
            'totalUser',
            'kategoriLabels',
            'kategoriValues',
            'kecamatanLabels',
            'kecamatanValues'
        ));
    }
}