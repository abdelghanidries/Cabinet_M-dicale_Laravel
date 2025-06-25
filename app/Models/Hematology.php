<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hematology extends Model
{
    use HasFactory;

    protected $fillable = [
        'iddoctor',
        'nomdoctor',
         'idpatient',
        'nompatient',
        'globules_rouges',
        'teneur_hemoglobine',
        'hematocrite',
        'globules_blancs',
        'formule_leucocytaire',
        'plaquettes',
    ];
}
