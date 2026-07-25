<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil (Update data)
     */
    public function show()
    {
        $user = Auth::user()->load('profile');
        return view('profile', compact('user'));
    }

    /**
     * Menyimpan data profil (Dari Modal Onboarding maupun Halaman Profil)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Input
        $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            // NIK harus unik di tabel profiles, KECUALI untuk profil milik user ini sendiri (saat update)
            'nik'            => 'required|string|size:16|unique:profiles,nik,' . ($user->profile->id ?? 'NULL'),
            'phone_number'   => 'required|string|max:20',
            'tempat_lahir'   => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|in:Pria,Wanita',
            'alamat_lengkap' => 'required|string',
        ], [
            'nik.unique'      => 'NIK ini sudah terdaftar di sistem. Gunakan NIK lain.',
            'nik.size'        => 'NIK harus tepat 16 digit.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi sesuai KTP.',
        ]);

        try {
            // 2. Simpan atau Update data
            // Jika user belum punya profile, Laravel akan membuat baris baru.
            // Jika sudah ada, Laravel akan memperbarui datanya.
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap'   => $request->nama_lengkap,
                    'nik'            => $request->nik,
                    'phone_number'   => $request->phone_number,
                    'tempat_lahir'   => $request->tempat_lahir,
                    'tanggal_lahir'  => $request->tanggal_lahir,
                    'jenis_kelamin'  => $request->jenis_kelamin,
                    'alamat_lengkap' => $request->alamat_lengkap,
                ]
            );

            // 3. Kembali dengan pesan sukses
            return back()->with('success', 'Profil Anda berhasil disimpan. Silakan lanjutkan pendaftaran.');

        } catch (\Exception $e) {
            // Jika gagal karena database error, kembali dengan pesan error
            return back()->with('error', 'Gagal menyimpan profil: ' . $e->getMessage())->withInput();
        }
    }
}