<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionDocument extends Model
{
    // Sesuaikan dengan nama tabel di migration Anda (documents)
    protected $table = 'documents'; 
    
    protected $fillable = ['submission_id', 'file_type', 'file_path', 'original_name'];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}