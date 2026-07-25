<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Carbon\Carbon;

class AdminReportController extends Controller
{
    public function index()
    {
        return view('admin.laporan');
    }

    public function getData(Request $request)
    {
        try {
            // 1. Query Utama: Mengambil data dengan status resmi akhir sistem Anda
            $baseQuery = Submission::with('businessDetail')
                                ->where('status', 'Tervalidasi Final');

            // 2. Filter Wilayah Kecamatan
            if ($request->kecamatan && $request->kecamatan != 'Semua Kecamatan') {
                $baseQuery->whereHas('businessDetail', function($q) use ($request) {
                    $q->where('address_data', 'like', '%' . $request->kecamatan . '%');
                });
            }

            // 3. Filter Kategori Usaha saat pencarian parameter
            if ($request->kategori && $request->kategori != 'Semua Kategori') {
                $baseQuery->whereHas('businessDetail', function($q) use ($request) {
                    $cat = strtolower(trim($request->kategori));
                    if ($cat == 'agro') {
                        $q->whereIn('business_category', ['agro', 'pangan-olahan', 'pangan olahan', 'Pangan Olahan']);
                    } elseif ($cat == 'tekstil-kerajinan') {
                        $q->whereIn('business_category', ['tekstil-kerajinan', 'kerajinan', 'Kerajinan']);
                    } elseif ($cat == 'lmea') {
                        $q->whereIn('business_category', ['lmea', 'jasa-aneka', 'jasa aneka', 'Jasa Aneka']);
                    } else {
                        $q->where('business_category', $request->kategori);
                    }
                });
            }

            // 4. Filter Berdasarkan Parameter Periode Waktu
            $reportQuery = clone $baseQuery;
            $startFilter = null;
            $endFilter = null;

            if ($request->periode == 'Bulan Ini') {
                $reportQuery->whereMonth('updated_at', Carbon::now()->month)
                            ->whereYear('updated_at', Carbon::now()->year);
            } elseif ($request->periode == 'Tahun Ini') {
                $reportQuery->whereYear('updated_at', Carbon::now()->year);
            } elseif ($request->periode == 'custom' && $request->start_date && $request->end_date) {
                $startFilter = Carbon::parse($request->start_date)->startOfDay();
                $endFilter = Carbon::parse($request->end_date)->endOfDay();
                $reportQuery->whereBetween('updated_at', [$startFilter, $endFilter]);
            }

            $results = $reportQuery->get();

            // 5. PERBAIKAN TOTAL: Logika filter diperluas agar mencakup teks "Pangan Olahan", "Kerajinan", dan "Jasa Aneka"
            $agroCount = $results->filter(function($i) {
                $cat = strtolower(trim(optional($i->businessDetail)->business_category ?? ''));
                return in_array($cat, ['agro', 'pangan-olahan', 'pangan olahan']);
            })->count();

            $kimiaCount = $results->filter(function($i) {
                $cat = strtolower(trim(optional($i->businessDetail)->business_category ?? ''));
                return in_array($cat, ['kimia-farmasi', 'kimia & farmasi', 'kimia']);
            })->count();

            $lmeaCount = $results->filter(function($i) {
                $cat = strtolower(trim(optional($i->businessDetail)->business_category ?? ''));
                return in_array($cat, ['lmea', 'jasa-aneka', 'jasa aneka']);
            })->count();

            $tekstilCount = $results->filter(function($i) {
                $cat = strtolower(trim(optional($i->businessDetail)->business_category ?? ''));
                return in_array($cat, ['tekstil-kerajinan', 'kerajinan']);
            })->count();

            $anekaCount = $results->filter(function($i) {
                $cat = strtolower(trim(optional($i->businessDetail)->business_category ?? ''));
                return $cat == 'aneka';
            })->count();

            // Statistik untuk Keperluan Widget Ringkasan Card Terbanyak atas
            $kategoriStatsForWidget = [
                'Pangan Olahan'     => $agroCount,
                'Kimia & Farmasi'   => $kimiaCount,
                'IKM LMEA'          => $lmeaCount,
                'Tekstil & Kerajinan'=> $tekstilCount,
                'IKM Aneka'         => $anekaCount,
            ];

            $topKategoriName = $results->count() > 0 ? array_search(max($kategoriStatsForWidget), $kategoriStatsForWidget) : '-';

            // 6. Hitung Statistik Sebaran Wilayah Kecamatan Berdasarkan Array DB Murni
            $kecLabels = ['Batu Aji', 'Batu Ampar', 'Belakang Padang', 'Bengkong', 'Bulang', 'Galang', 'Lubuk Baja', 'Nongsa', 'Sagulung', 'Sei Beduk', 'Sekupang', 'Batam Kota'];
            $kecData = [];
            foreach ($kecLabels as $label) {
                $kecData[] = $results->filter(function($i) use ($label) {
                    $addr = optional($i->businessDetail)->address_data;
                    $kec = $addr['kecamatan'] ?? '';
                    return strtolower(trim($kec)) == strtolower(trim($label)) || str_contains(json_encode($addr), $label);
                })->count();
            }

            // 7. Logika Tren Pertumbuhan Akumulasi Bulanan (Jan - Des)
            $trenData = [];
            for ($m = 1; $m <= 12; $m++) {
                $trenQuery = clone $baseQuery;
                if ($request->periode == 'custom' && $startFilter && $endFilter) {
                    $trenQuery->whereYear('updated_at', Carbon::now()->year)
                              ->whereMonth('updated_at', $m)
                              ->whereBetween('updated_at', [$startFilter, $endFilter]);
                } else {
                    $trenQuery->whereYear('updated_at', Carbon::now()->year)
                              ->whereMonth('updated_at', $m);
                }
                $trenData[] = $trenQuery->count();
            }

            // 8. Return Response JSON yang Sangat Sinkron dengan JavaScript Laporan Anda
            return response()->json([
                'total' => $results->count(),
                'topKategori' => $topKategoriName,
                'topKecamatan' => $results->count() > 0 ? $kecLabels[array_search(max($kecData), $kecData)] : '-',
                'isFilteredKecamatan' => ($request->kecamatan != 'Semua Kecamatan'),
                'isFilteredKategori' => ($request->kategori != 'Semua Kategori'),
                'charts' => [
                    'agro'              => $agroCount,
                    'kimia_farmasi'     => $kimiaCount,
                    'lmea'              => $lmeaCount,
                    'tekstil_kerajinan' => $tekstilCount,
                    'aneka'             => $anekaCount,
                    
                    'kecamatanLabels'   => $kecLabels,
                    'kecamatanData'     => $kecData,
                    'trenData'          => $trenData
                ],
                'periodeText' => $request->periode == 'custom' 
                    ? Carbon::parse($request->start_date)->format('d/m/Y') . ' s/d ' . Carbon::parse($request->end_date)->format('d/m/Y') 
                    : $request->periode
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}