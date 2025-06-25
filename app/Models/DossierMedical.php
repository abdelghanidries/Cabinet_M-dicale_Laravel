<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DossierMedical extends Model
{
    protected $fillable = ['radiographie', 'resultats_analyse', 'consultation_id'];
    
    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }
}
