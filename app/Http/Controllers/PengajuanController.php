<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\BusinessDetail;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    /**
     * 1. DAFTAR PENGAJUAN (INDEX)
     */
    public function index()
    {
        $submissions = Submission::where('user_id', Auth::id())
                                 ->with('businessDetail')
                                 ->latest()
                                 ->get();

        return view('pengajuan', compact('submissions'));
    }

    /**
     * 2. DETAIL PENGAJUAN (SHOW)
     */
    public function show($id)
    {
        $submission = Submission::where('user_id', Auth::id())
                                ->with(['businessDetail', 'documents'])
                                ->findOrFail($id);

        return view('pengajuan_detail', compact('submission'));
    }

    /**
     * 3. HALAMAN EDIT/REVISI (EDIT)
     */
    public function edit($id)
    {
        $submission = Submission::where('user_id', Auth::id())->findOrFail($id);

        if ($submission->status !== 'Perlu Perbaikan') {
            return redirect()->route('pengajuan.index')
                             ->with('error', 'Pengajuan ini tidak dalam masa revisi.');
        }

        $businessDetail = $submission->businessDetail;
        
        // Memastikan data alamat dan form_data siap digunakan di View
        $addressData = $businessDetail->address_data ?? [];
        $formData = $businessDetail->form_data ?? [];

        return view('pengajuan_edit', compact('submission', 'businessDetail', 'addressData', 'formData'));
    }

    /**
     * 4. PROSES KIRIM ULANG PERBAIKAN (UPDATE)
     */
    public function update(Request $request, $id)
    {
        $submission = Submission::where('user_id', Auth::id())->findOrFail($id);

        // Validasi sesuai nama input di Form Wizard Anda
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pemilik'    => 'required|string',
            'kontak'          => 'required',
            'kecamatan'       => 'required',
            'f_foto'          => 'nullable|image|max:2048',
            'f_ktp'           => 'nullable|image|max:2048',
            'f_legalitas'     => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $detail = $submission->businessDetail;

            // Mapping Poin 1 - 13 ke Kolom Database Utama
            $detail->business_name     = $request->nama_perusahaan; // poin 2
            $detail->owner_name        = $request->nama_pemilik;    // poin 3
            $detail->business_form     = $request->bentuk_usaha;    // poin 1
            $detail->year_established  = $request->tahun_berdiri;   // poin 11
            $detail->investment_value  = $request->investasi;       // poin 12
            $detail->contact_person    = $request->kontak;          // poin 6
            
            // Mengambil NIB dari tabel perizinan poin 15 (Index 0)
            $detail->nib = $request->iz_no[0] ?? null;

            // Update Total Tenaga Kerja (Poin 10)
            $detail->total_workers = (int)$request->tk_l + (int)$request->tk_p;

            // Simpan Data Alamat ke JSON (Sangat penting untuk Filter Kecamatan Admin)
            $detail->address_data = [
                'kota'      => 'Batam',
                'kecamatan' => $request->kecamatan, // Data filter kecamatan
                'kelurahan' => $request->kelurahan,
                'jalan'     => $request->jalan,
                'telp_fax'  => $request->telp_fax,
                'koordinat' => $request->koordinat
            ];

            // Simpan data sisa (Poin 13-25) ke JSON form_data
            $detail->form_data = [
                'gender'        => $request->gender,
                'pendidikan'    => $request->pendidikan,
                'email'         => $request->email,
                'website'       => $request->website,
                'kube'          => [
                    'nama'    => $request->kube_nama,
                    'ketua'   => $request->kube_ketua,
                    'noreg'   => $request->kube_noreg,
                    'tahun'   => $request->kube_tahun,
                    'anggota' => $request->kube_anggota,
                ],
                'produk_kapasitas' => [
                    'nama'  => $request->p_nama,
                    'jml'   => $request->p_jml,
                    'nilai' => $request->p_nilai,
                ],
                'perizinan' => [
                    'tahun' => $request->iz_thn,
                    'nomor' => $request->iz_no,
                ],
                'permasalahan'  => $request->masalah,
                'kebutuhan_dev' => $request->kebutuhan_dev,
            ];

            $detail->save();

            // 5. Update File (Sesuai nama input poin 26)
            if ($request->hasFile('f_foto')) $this->handleFileUpload($submission, $request->file('f_foto'), 'FOTO_PRODUK');
            if ($request->hasFile('f_ktp')) $this->handleFileUpload($submission, $request->file('f_ktp'), 'KTP');
            if ($request->hasFile('f_legalitas')) $this->handleFileUpload($submission, $request->file('f_legalitas'), 'LEGALITAS');
            if ($request->hasFile('f_kemasan')) $this->handleFileUpload($submission, $request->file('f_kemasan'), 'KEMASAN');
            if ($request->hasFile('f_lainnya')) $this->handleFileUpload($submission, $request->file('f_lainnya'), 'DOKUMEN_LAIN');

            // Kembalikan Status Pengajuan ke Admin
            $submission->status = 'Menunggu Verifikasi';
            $submission->notes = null; 
            $submission->save();

            DB::commit();
            return redirect()->route('pengajuan.index')->with('success', 'Perbaikan berhasil dikirim kembali ke Admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses perbaikan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 5. HELPER UPLOAD FILE
     */
    private function handleFileUpload($submission, $file, $type)
    {
        $path = $file->store('documents', 'public');
        $document = $submission->documents()->where('document_type', $type)->first();

        if ($document) {
            Storage::disk('public')->delete($document->file_path);
            $document->update([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
            ]);
        } else {
            $submission->documents()->create([
                'document_type' => $type,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
            ]);
        }
    }
}