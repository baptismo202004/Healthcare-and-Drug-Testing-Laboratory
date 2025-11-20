<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdditionalHardcopy extends Model
{
    use HasFactory;

    protected $table = 'additional_hardcopies';

    protected $fillable = [
        'patient_id',
        'lab_result_id',
        'amount_paid',
        'status',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function labResult()
    {
        return $this->belongsTo(LabResult::class, 'lab_result_id');
    }
}
