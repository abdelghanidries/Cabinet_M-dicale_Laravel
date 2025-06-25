<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalImage extends Model
{
    use HasFactory;

    protected $table = 'medical_images';
    protected $fillable = ['image', 'description','patient_id'];
    // Dans votre modèle MedicalImage
public function patient()
{
    return $this->belongsTo(Patient::class);
}

}
