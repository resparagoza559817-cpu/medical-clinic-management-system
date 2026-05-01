<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'appointment_time', 
        'base_fee', 'additional_charges', 'total_fee', 'status'
    ];

    protected static function booted()
    {
        static::creating(function ($appointment) {
            $appointment->total_fee = $appointment->base_fee + $appointment->additional_charges;
        });
    }

    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
}