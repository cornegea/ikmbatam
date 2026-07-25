<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Relasi ke User (Pemilik Pengajuan)
     * Ini adalah bagian yang menyebabkan error jika tidak ada.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Detail Bisnis (Poin 1-25)
     */
    public function businessDetail()
    {
        return $this->hasOne(BusinessDetail::class);
    }

    /**
     * Relasi ke Dokumen Lampiran (Poin 26)
     */
    public function documents()
    {
        return $this->hasMany(SubmissionDocument::class);
    }
}