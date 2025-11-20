<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use App\Models\Service;
use App\Models\Booking;

class Patient extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'birthdate',
        'age', 'gender', 'street', 'region', 'city', 'zip_code',
    ];

    // Auto-hash ONLY if not already hashed
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = 
                strlen($value) === 60 && preg_match('/^\$2y\$/', $value)
                ? $value // already hashed
                : Hash::make($value);
        }
    }

    /**
     * Relationship: Get all services booked by this patient
     */
public function services()
{
    return $this->belongsToMany(Service::class, 'patient_services', 'patient_id', 'service_id')
                ->withPivot(['price']); // only columns that actually exist
}

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'patient_id');
    }

    /**
     * Optional: Full name accessor (if you later store first_name & last_name separately)
     */
    public function getFullNameAttribute()
    {
        return $this->name; // or "$this->first_name $this->last_name" if you change schema
    }
}

