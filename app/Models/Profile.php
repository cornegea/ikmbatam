<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
        'phone_number',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat_lengkap',
    ];

    // ===============================================
    // RELASI DATABASE DITAMBAHKAN DI SINI
    // ===============================================

    /**
     * Relasi Inverse One-to-One: 1 Profile dimiliki oleh 1 User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}