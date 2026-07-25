<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\OTPController;
// --- IMPORT CONTROLLERS ---
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPengajuanController;
use App\Http\Controllers\AdminTerverifikasiController;
use App\Http\Controllers\AdminHistoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDatabaseController;
use App\Http\Controllers\AdminReportController; // Tambahkan ini di baris atas


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan
Route::get('/', function () {
    return view('welcome');
});

// ===============================================
// 1. OTENTIKASI (GUEST)
// ===============================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// ===============================================
// 2. ROUTE VERIFIKASI EMAIL (SISTEM OTP)
// ===============================================

// Halaman input angka OTP
Route::get('/email/verify', function () {
    return view('auth.verify-otp');
})->middleware('auth')->name('verification.notice');

// Proses pengecekan angka OTP saat tombol diklik
Route::post('/verify-otp', [OTPController::class, 'verify'])->name('otp.verify');

// Fitur kirim ulang kode (Jika user tidak menerima email)
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');


// ===============================================
// 3. RUTE PELAKU IKM (WAJIB LOGIN & VERIFIED)
// ===============================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');
    Route::get('/pengaturan', function () { return view('pengaturan'); })->name('pengaturan.show');

    // Formulir
    Route::get('/form/{kategori}', [SubmissionController::class, 'create'])->name('form.show');
    Route::post('/form', [SubmissionController::class, 'store'])->name('form.store');

    // Manajemen Pengajuan
    // Rute Manajemen Pengajuan (Sesuai yang diperbaiki)
    Route::get('/pengajuan', [SubmissionController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}', [SubmissionController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{id}/edit', [SubmissionController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{id}/update', [SubmissionController::class, 'update'])->name('pengajuan.update');
});

// Rute untuk membersihkan sesi jika terjebak
Route::get('/force-logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
});

// ===============================================
// 4. RUTE ADMIN DISPERINDAG
// ===============================================
Route::prefix('admin')->middleware(['auth', 'is_admin', 'verified'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Manajemen Pengguna/Akun IKM (Pusat Kontrol User)
    Route::get('/manajemen-pengguna', [AdminController::class, 'userIndex'])->name('admin.users.index');

    Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('admin.pengajuan');
    Route::get('/pengajuan/{id}', [AdminPengajuanController::class, 'show'])->name('admin.pengajuan.show');
    Route::post('/pengajuan/{id}/verify', [AdminPengajuanController::class, 'verify'])->name('admin.pengajuan.verify');
    
    Route::get('/dataterverifikasi', [AdminTerverifikasiController::class, 'index'])->name('admin.dataterverifikasi');
    Route::post('/dataterverifikasi/{id}/confirm', [AdminTerverifikasiController::class, 'confirm'])->name('admin.dataterverifikasi.confirm');
    
    Route::get('/databaseikm', [App\Http\Controllers\AdminDatabaseController::class, 'index'])->name('admin.databaseikm');
    Route::get('/histori', [AdminHistoryController::class, 'index'])->name('admin.histori');
    Route::delete('/histori/{id}', [AdminHistoryController::class, 'destroy'])->name('admin.histori.destroy');
    Route::delete('/histori-clear', [AdminHistoryController::class, 'clearAll'])->name('admin.histori.clear');
    Route::get('/user-profile/{id}', [App\Http\Controllers\AdminController::class, 'userShow'])->name('admin.users.show');
    Route::get('/laporan', [AdminReportController::class, 'index'])->name('admin.laporan');
    Route::post('/laporan/get-data', [AdminReportController::class, 'getData'])->name('admin.laporan.data');
    Route::get('/manajemen', function () { return view('admin.manajemen'); })->name('admin.manajemen');
    Route::get('/profile', function () { return view('admin.profile'); })->name('admin.profile');
    Route::get('/admin/database-ikm/export', [AdminDatabaseController::class, 'export'])->name('admin.databaseikm.export');
    
});