<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'lab_test_id',
        'file_path',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
