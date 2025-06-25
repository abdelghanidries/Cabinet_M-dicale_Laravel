<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaboratoireImage extends Model
{
    // Nom de la table associée au modèle
    protected $table = 'laboratoir_images';

    // Les colonnes que vous souhaitez remplir massivement (si vous en avez)
    protected $fillable = ['image', 'description'];
}