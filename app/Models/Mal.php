<?php

namespace App\Models;
//use Illuminate\Contracts\Auth\Authenticatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Illuminate\Foundation\Auth\User;
use Illuminate\Foundation\Auth\User as Authenticatable;





class Mal extends Authenticatable
{
    use HasFactory;
    protected $table ='medicalanalysislaboratory';
    
   protected $guard = 'medicalanalysislaboratory'; 

    protected $fillable = [
        'name', 'email', 'password','adress','adressproofpic','licensepic','docpic',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

}
