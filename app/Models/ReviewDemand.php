<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ReviewDemand extends Authenticatable
    {
        use Notifiable;


        protected $fillable = [
            'name', 'surname','dateofbirth','email','role','speciality','adress','adressproofpic','licensepic','docorcenterpic',
        ];

        protected $table ='review_demands';
    }

