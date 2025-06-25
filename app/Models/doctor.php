<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;



    

    class  doctor extends Authenticatable
    {
        use Notifiable;

        protected $guard = 'doctor';

        protected $fillable = [
            'name', 'email', 'password','speciality','adress','adressproofpic','licensepic','docpic',
        ];

        protected $hidden = [
            'password', 'remember_token',
        ];
        public function event()
    {
        return $this->hasMany(Event::class,'Event_id');
    }
    public function appointment()
    {
        return $this->belongsTo(Appointment::class,'Appointment_id');
        
    }

    }

