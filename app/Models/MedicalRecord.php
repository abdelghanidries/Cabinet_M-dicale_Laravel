<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;


    protected $table = 'medical_records';
    protected $fillable = [
        'image', 'description', 'resultat', 'patient_id'
    ];


    
public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    

}
