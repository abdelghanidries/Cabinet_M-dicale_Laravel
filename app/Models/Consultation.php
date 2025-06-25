<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    
    protected $fillable = ['nom_medecin', 'patient_id'];
    
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
