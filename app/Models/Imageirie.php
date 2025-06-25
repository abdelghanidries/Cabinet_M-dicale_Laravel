<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imageirie extends Model
{
    use HasFactory;

    protected $fillable = [
        'iddoctor',
        'nomdoctor',
         'idpatient',
        'nompatient',
        'IRM',
        'Tomodensitométrie',
        'Échographie',
        'Médecine_nucléaire',
        'Radiologie_interventionnelle',

    ];

}
