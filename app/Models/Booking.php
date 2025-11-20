<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'patient_id',   // 🔄 changed from user_id
        'service_id',
        'booking_date',
        'status',
        'payment_method',
        'base_reference',
        'reference_number',
        'booked_at',
        'payment_status',
        'payment_proof',
        // Queueing & Settlement
        'queue_number',
        'settled_at',
        'settled_by',
        'cashier_amount',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
        'settled_at'   => 'datetime',
        'queue_number' => 'integer',
        'cashier_amount' => 'decimal:2',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id'); // 🔄 points to Patient model
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
