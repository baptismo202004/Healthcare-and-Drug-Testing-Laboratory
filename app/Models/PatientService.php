<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientService extends Model
{
    use HasFactory;

    // Add all columns you want to mass assign
   protected $fillable = [
    'patient_id',
    'service_id',      // optional if you want to store service ID
    'service_name',
    'price',
    'appointment_date',
    'status',
    'transaction_id',
    'booked_at',
];

}
