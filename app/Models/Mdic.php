<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;




class Mdic extends Authenticatable
{
    use HasFactory;

    protected $table = 'medicaldiagnosticimagingcenter';
    protected $guard = 'medicaldiagnosticimagingcenter';

    protected $fillable = [
        'name', 'email', 'password', 'adress', 'adressproofpic', 'licensepic', 'docpic',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}   












// class Mdic extends Model
// {
//     use HasFactory;
//     protected $table ='medicaldiagnosticimagingcenter';
//     protected $guard ='medicaldiagnosticimagingcenter';
//     protected $fillable = [
//         'name', 'email', 'password','adress','adressproofpic','licensepic','docpic',
//     ];

//     protected $hidden = [
//         'password', 'remember_token',
//     ];
// }
