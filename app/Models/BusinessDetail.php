<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessDetail extends Model
{
    protected $guarded = []; 

    protected $casts = [
        'address_data'   => 'array', // Menyimpan Poin 9 (Kecamatan ada di sini)
        'form_data'      => 'array', // <--- TAMBAHKAN INI (Untuk menampung sisa poin 1-25)
        'employee_data'  => 'array',
        'kube_data'      => 'array',
        'product_data'   => 'array',
        'permit_data'    => 'array',
        'material_data'  => 'array',
        'equipment_data' => 'array',
        'history_data'   => 'array',
        'hki_data'       => 'array',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}