<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Mail;

class AdminPengajuanController extends Controller
{
    /**
     * Menampilkan daftar semua pengajuan di halaman utama admin
     */
    public function index(Request $request)
    {
        // 1. DATA UTAMA: Hanya menampilkan yang statusnya 'Menunggu Verifikasi' dengan pagination
        // Jika statusnya sudah diubah (Disetujui/Ditolak), data otomatis hilang dari tabel ini
        $submissions = Submission::with(['user.profile', 'businessDetail'])
            ->where('status', 'Menunggu Verifikasi') 
            ->latest()
            ->paginate(10);

        // 2. DATA PENDUKUNG: Untuk keperluan tabulasi atau card ringkasan (opsional)
        $antreanPengajuan = Submission::with(['user.profile', 'businessDetail'])
            ->whereIn('status', ['Menunggu Verifikasi', 'Perlu Perbaikan'])
            ->latest()
            ->get();
            
        $dataTerverifikasi = Submission::with(['user.profile', 'businessDetail'])
            ->where('status', 'Disetujui Online')
            ->latest()
            ->get();
            
        $databaseFinal = Submission::with(['user.profile', 'businessDetail'])
            ->where('status', 'Tervalidasi Final')
            ->latest()
            ->get();

        return view('admin.pengajuan', compact('submissions', 'antreanPengajuan', 'dataTerverifikasi', 'databaseFinal'));
    }

    /**
     * Menampilkan detail satu pengajuan untuk diperiksa oleh Admin
     */
    public function show($id)
    {
        $submission = Submission::with(['user.profile', 'businessDetail', 'documents'])->findOrFail($id);
        
        // PANEL AKSI KINI JUGA MUNCUL SAAT STATUSNYA 'Disetujui Online'
        $show_action_panel = in_array($submission->status, [
            'Menunggu Verifikasi', 
            'Perlu Perbaikan', 
            'Disetujui Online' // <--- Tambahkan ini
        ]);
        
        return view('admin.pengajuan_detail', compact('submission', 'show_action_panel'));
    }

    /**
     * Memproses keputusan verifikasi online dan mengirim notifikasi email otomatis
     */
    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Disetujui Online,Perlu Perbaikan,Ditolak',
            'notes' => 'nullable|string'
        ]);

        // Memuat relasi 'user' untuk mengambil alamat email pendaftar
        $submission = Submission::with('user')->findOrFail($id);
        
        // 1. Update status dan catatan revisi di database
        $submission->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        // 2. Logika Pengiriman Notifikasi Email ke Pelaku IKM
        if ($submission->user && $submission->user->email) {
            $emailTujuan = $submission->user->email;
            $statusBaru = $request->status;
            $catatan = $request->notes ?? 'Tidak ada catatan tambahan.';

            $pesanEmail = "Halo, pengajuan pendaftaran IKM Anda telah ditinjau oleh Admin Disperindag Kota Batam.\n\n"
                        . "Status pengajuan saat ini : {$statusBaru}\n"
                        . "Catatan Admin             : {$catatan}\n\n"
                        . "Untuk informasi lebih lanjut atau konfirmasi kunjungan loket, silakan hubungi petugas pelayanan IKM kami:\n"
                        . "Nama              : Raja Syafira\n"
                        . "No. HP/WhatsApp   : 0823883838320\n\n"
                        . "Silakan login kembali ke sistem web Disperindag untuk melihat riwayat pengajuan Anda.\n\n"
                        . "Terima kasih.";

            try {
                Mail::raw($pesanEmail, function ($message) use ($emailTujuan) {
                    $message->to($emailTujuan)
                            ->subject('Pemberitahuan Status Pengajuan IKM - Disperindag Batam');
                });
            } catch (\Exception $e) {
                // Abaikan error jika email gagal terkirim (misal karena jaringan)
            }
        }

        // Ganti bagian pengalihan (redirect) menjadi ini:
return redirect()->route('admin.pengajuan')->with('success', 'Status pengajuan berhasil diperbarui menjadi ' . $request->status . '. Notifikasi email telah diproses.');
    }

    /**
     * Memproses Konfirmasi Kunjungan (Validasi Fisik di Loket Disperindag)
     */
    public function konfirmasiKunjungan(Request $request, $id)
    {
        // Validasi input dari form modal/tombol di halaman Data Final
        $request->validate([
            'status' => 'required|in:Tervalidasi Final,Perlu Perbaikan,Ditolak',
            'notes' => 'nullable|string'
        ]);

        $submission = Submission::with('user')->findOrFail($id);

        // Update status sesuai keputusan saat kunjungan fisik
        $submission->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        // (Opsional) Jika ditolak/revisi saat di kantor, bisa kirim email lagi
        if (in_array($request->status, ['Perlu Perbaikan', 'Ditolak']) && $submission->user && $submission->user->email) {
            $emailTujuan = $submission->user->email;
            $pesanEmail = "Pemberitahuan Hasil Verifikasi Fisik IKM.\n\n"
                        . "Status: {$request->status}\n"
                        . "Catatan: {$request->notes}\n\n"
                        . "Silakan login ke sistem untuk melengkapi kekurangan berkas.";
            
            try {
                Mail::raw($pesanEmail, function ($message) use ($emailTujuan) {
                    $message->to($emailTujuan)->subject('Hasil Verifikasi Fisik IKM - Disperindag Batam');
                });
            } catch (\Exception $e) {}
        }

        return redirect()->back()->with('success', 'Keputusan validasi fisik berhasil disimpan: ' . $request->status);
    }
}