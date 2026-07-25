<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\BusinessDetail;
use App\Models\SubmissionDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * 1. Menampilkan Daftar Pengajuan Pelaku Usaha
     */
    public function index()
    {
        $submissions = Submission::where('user_id', Auth::id())->latest()->get();
        return view('pengajuan', compact('submissions'));
    }

    /**
     * 2. Menampilkan Form Pendaftaran Berdasarkan Kategori
     */
    public function create($kategori)
    {
        $validKategori = ['agro', 'kimia-farmasi', 'lmea', 'tekstil-kerajinan', 'aneka'];
        
        if (!in_array($kategori, $validKategori)) {
            abort(404, 'Kategori IKM tidak valid.');
        }

        return view('form-pendaftaran', compact('kategori'));
    }

    /**
     * 3. Menyimpan Data Baru dari Form (Store) - Sinkronisasi Poin 1 - 25
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Dasar & Berkas Wajib
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pemilik'    => 'required|string|max:255',
            'kontak'          => 'required',
            'kecamatan'       => 'required',
            'f_foto'          => 'required|image|max:2048',
            'f_ktp'           => 'required|file|max:2048',
            'f_legalitas'     => 'required|file|max:2048',
        ]);

        // 2. Cek Validasi Duplikasi NIB dari Array Input Tabel 14
        if ($request->has('prod_nib')) {
            $inputNibs = array_filter($request->prod_nib); // Menyaring NIB yang tidak kosong
            
            foreach ($inputNibs as $nib) {
                // Melakukan pencarian teks di dalam JSON product_data database
                $exists = BusinessDetail::where('product_data', 'LIKE', '%"' . $nib . '"%')->exists();
                
                if ($exists) {
                    return back()->withErrors(['Gagal: NIB (' . $nib . ') sudah terdaftar di sistem!'])->withInput();
                }
            }
        }

        // 3. Proses Transaksi Penyimpanan Data Lengkap
        try {
            DB::beginTransaction();

            // Simpan Induk Pengajuan
            $submission = Submission::create([
                'user_id' => Auth::id(),
                'status'  => 'Menunggu Verifikasi',
            ]);

            // Panggil Helper Helper untuk Menyusun Detail & Upload Berkas
            $this->processBusinessDetail($request, $submission->id);
            $this->handleUpload($request, $submission->id);

            DB::commit();
            return redirect()->route('pengajuan.index')->with('success', 'Pendaftaran Berhasil Dikirim!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors('Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 4. Menampilkan Halaman Edit (Perbaikan)
     */
    public function edit($id)
    {
        $submission = Submission::with(['businessDetail', 'documents'])->where('user_id', Auth::id())->findOrFail($id);
        
        if ($submission->status !== 'Perlu Perbaikan') {
            return redirect()->route('pengajuan.index')->with('error', 'Status tidak mengizinkan perbaikan.');
        }

        return view('pengajuan_edit', compact('submission'));
    }

    /**
     * 5. Memproses Update Perbaikan Berkas (Update)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pemilik'    => 'required|string|max:255',
            'kontak'          => 'required',
            'kecamatan'       => 'required',
            'f_foto'          => 'nullable|image|max:2048',
            'f_ktp'           => 'nullable|file|max:2048',
            'f_legalitas'     => 'nullable|file|max:2048',
        ]);

        if ($request->has('prod_nib')) {
            $inputNibs = array_filter($request->prod_nib);
            foreach ($inputNibs as $nib) {
                $exists = BusinessDetail::where('submission_id', '!=', $id)
                                        ->where('product_data', 'LIKE', '%"' . $nib . '"%')
                                        ->exists();
                if ($exists) {
                    return back()->withErrors(['Gagal: NIB (' . $nib . ') sudah dipakai perusahaan lain!'])->withInput();
                }
            }
        }

        try {
            DB::beginTransaction();

            $submission = Submission::where('user_id', Auth::id())->findOrFail($id);

            // Kembalikan status menjadi Menunggu Verifikasi
            $submission->update([
                'status' => 'Menunggu Verifikasi',
                'notes'  => null 
            ]);

            $this->processBusinessDetail($request, $submission->id);
            $this->handleUpload($request, $submission->id);

            DB::commit();
            return redirect()->route('pengajuan.index')->with('success', 'Perbaikan Berhasil Disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors('Gagal menyimpan perbaikan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * HELPER UTAMA: Mengonversi Kolom Form Menjadi Array JSON yang Terstruktur dan Sinkron
     */
    private function processBusinessDetail($request, $submissionId)
    {
        return BusinessDetail::updateOrCreate(
            ['submission_id' => $submissionId],
            [
                // Poin 1 - 8
                'bentuk_usaha'      => $request->bentuk_usaha,
                'business_name'     => $request->nama_perusahaan,
                'owner_name'        => $request->nama_pemilik,
                'gender'            => $request->gender,
                'education'         => $request->pendidikan,
                'contact'           => $request->kontak,
                'email'             => $request->email,
                'website'           => $request->website,
                'business_category' => $request->kategori, // Diambil dari hidden input kategori
                
                // Poin 9: Alamat Perusahaan
                'address_data'      => [
                    'kota'      => 'Batam', 
                    'kecamatan' => $request->kecamatan, 
                    'kelurahan' => $request->kelurahan,
                    'jalan'     => $request->jalan, 
                    'telp_fax'  => $request->telp_fax, 
                    'koordinat' => $request->koordinat
                ],

                // Poin 10: Tenaga Kerja
                'employee_data'     => [
                    'l'     => $request->tk_l, 
                    'p'     => $request->tk_p, 
                    'total' => $request->tk_total
                ],

                // Poin 11 - 12
                'established_year'  => $request->tahun_berdiri,
                'investment_value'  => $request->investasi,
                
                // Poin 13: Kelompok KUBE
                'kube_data'         => [
                    'is_kube' => $request->is_kube, 
                    'nama'    => $request->kube_nama, 
                    'noreg'   => $request->kube_noreg
                ],
                
                // Poin 14: Tabel Produk Dinamis
                'product_data'      => [
                    'nama'  => $request->prod_nama, 
                    'jml'   => $request->prod_jml, 
                    'sat'   => $request->prod_satuan, 
                    'nilai' => $request->prod_nilai, 
                    'nib'   => $request->prod_nib, 
                    'pirt'  => $request->prod_pirt, 
                    'halal' => $request->prod_halal
                ],

                // Poin 15 & 16: Tabel Rincian Penjualan & Bahan Baku
                'material_data'     => [
                    'j_nama'      => $request->penj_nama, 
                    'j_tuj'       => $request->penj_tujuan, 
                    'j_jml'       => $request->penj_jml, 
                    'j_sat'       => $request->penj_satuan, 
                    'j_hrg'       => $request->penj_harga, 
                    'b_prod_nama' => $request->bbaku_prod_nama, 
                    'b_nama'      => $request->bbaku_nama, 
                    'b_kons'      => $request->bbaku_konsumsi, 
                    'b_keb'       => $request->bbaku_kebutuhan, 
                    'b_sat'       => $request->bbaku_satuan, 
                    'b_hrg'       => $request->bbaku_harga, 
                    'b_asal'      => $request->bbaku_asal
                ],
                
                // Poin 17 & 18: Tabel Konsumsi Bahan Bakar & Mesin Peralatan
                'equipment_data'    => [
                    'bb_nama' => $request->bb_nama, 
                    'bb_jml'  => $request->bb_jml, 
                    'bb_sat'  => $request->bb_sat, 
                    'bb_hrg'  => $request->bb_hrg, 
                    'm_nama'  => $request->m_nama, 
                    'm_kap'   => $request->m_kap, 
                    'm_unit'  => $request->m_unit, 
                    'm_hrg'   => $request->m_hrg, 
                    'm_per'   => $request->m_per
                ],
                
                // Poin 19 & 20: Tabel Riwayat Bimtek & Pameran Promosi
                'history_data'      => [
                    'bim_penyelenggara' => $request->bim_penyelenggara, 
                    'bim_instansi'      => $request->bim_instansi, 
                    'bim_tema'          => $request->bim_tema, 
                    'pro_penyelenggara' => $request->pro_penyelenggara, 
                    'pro_lokasi'        => $request->pro_lokasi, 
                    'pro_tahun'         => $request->pro_tahun, 
                    'pro_tema'          => $request->pro_tema
                ],

                // Poin 21 & 22: Tabel Piagam Penghargaan & HKI
                'hki_data'          => [
                    'pia_instansi' => $request->pia_instansi, 
                    'pia_nomor'    => $request->pia_nomor, 
                    'hki_nama'     => $request->hki_nama, 
                    'hki_nomor'    => $request->hki_nomor
                ],
                
                // Poin 23 & 24: Kolom Teks Kendala & Masalah
                'problems'          => $request->masalah,
                'development_needs' => $request->kebutuhan_dev,
            ]
        );
    }

    /**
     * HELPER FILE UPLOAD: Mengamankan Ungguhan Dokumen Poin 25
     */
    private function handleUpload($request, $submissionId)
    {
        $files = [
            'f_foto'      => 'Foto Produk Berwarna', 
            'f_kemasan'   => 'Sample Kemasan', 
            'f_ktp'       => 'Fotocopy KTP Pemilik', 
            'f_legalitas' => 'Fotocopy Legalitas', 
            'f_lainnya'   => 'Dokumen Lainnya',
            'f_kube'      => 'Berkas KUBE'
        ];
        
        foreach ($files as $key => $label) {
            if ($request->hasFile($key)) {
                // Hapus berkas lama jika sistem mendeteksi ini proses perbaikan berkas (update)
                $oldDoc = SubmissionDocument::where('submission_id', $submissionId)->where('file_type', $label)->first();
                if ($oldDoc) { 
                    Storage::disk('public')->delete($oldDoc->file_path); 
                    $oldDoc->delete(); 
                }
                
                // Simpan Berkas Baru ke Disk Publik
                $path = $request->file($key)->store('submissions/documents', 'public');
                SubmissionDocument::create([
                    'submission_id' => $submissionId, 
                    'file_type'     => $label, 
                    'file_path'     => $path, 
                    'original_name' => $request->file($key)->getClientOriginalName()
                ]);
            }
        }
    }

    /**
     * 6. Menampilkan Detail Pengajuan Sisi User (Jika diperlukan)
     */
    public function show($id)
    {
        $submission = Submission::with(['businessDetail', 'documents'])->findOrFail($id);
        return view('pengajuan_detail', compact('submission'));
    }
}