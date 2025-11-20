<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
    protected $table = 'lab_results';

    // Update fillable to match the new table structure
    protected $fillable = [
        'patient_name',
        'file_path',
        'release_date',
        'release_time',
    ];

    protected $casts = [
        'release_date' => 'date', // or 'datetime' if your column is datetime
        'release_time' => 'string',
    ];

    // If you no longer have patient_id, remove the relationship
    // Or you can keep it if you still want to relate via a virtual patient lookup
    // public function patient()
    // {
    //     return $this->belongsTo(Patient::class, 'patient_id');
    // }
}
