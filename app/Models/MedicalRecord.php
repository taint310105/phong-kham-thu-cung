<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = [
        'appointment_id',
        'pet_id',
        'doctor_id',
        'symptoms',
        'diagnosis',
        'notes',
        'next_vaccine_date',
        'is_reminded',
    ];

    protected $casts = [
        'next_vaccine_date' => 'date',
        'is_reminded' => 'boolean',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function scopeNeedsReminder($query)
    {
        return $query->where('next_vaccine_date', '<=', now()->addDays(3))
            ->where('next_vaccine_date', '>=', now()->addDay())
            ->where('is_reminded', false);
    }
}