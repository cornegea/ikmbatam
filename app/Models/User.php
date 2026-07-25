<?php

namespace App\Models;

// 1. BARIS INI WAJIB ADA
use Illuminate\Contracts\Auth\MustVerifyEmail; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Notifications\SendOTPVerification; // Tambahkan ini agar sistem kenal notifikasi OTP kita

// 2. TAMBAHKAN 'implements MustVerifyEmail' di sini
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * KUSTOMISASI: Kirim Notifikasi Kode OTP, bukan Link
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new SendOTPVerification);
    }

    // ===============================================
    // RELASI DATABASE
    // ===============================================

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}