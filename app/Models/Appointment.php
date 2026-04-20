<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'status',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    /**
     * Check if a time slot is already booked for a doctor
     */
    public static function isSlotBooked($doctor_id, $appointment_date, $appointment_time)
    {
        return self::where('doctor_id', $doctor_id)
                   ->where('appointment_date', $appointment_date)
                   ->where('appointment_time', $appointment_time)
                   ->whereNotIn('status', ['cancelled'])
                   ->exists();
    }
}