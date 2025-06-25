<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'doctor_name',
        'speciality',
        'appointment_datetime',
        'name_user',
        'dateOfB_user',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(users::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
