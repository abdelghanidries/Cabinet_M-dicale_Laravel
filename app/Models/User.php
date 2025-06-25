<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'surname',
        'birthday',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    protected $table ='users';
    protected $primarykey='id';
    public $incrementing=true; 
    public $timestamps=true;  
    public function eventsAsDoctor()
    {
        return $this->hasMany(Event::class, 'doctor_id');
    }

    public function eventsAsPatient()
    {
        return $this->hasMany(Event::class, 'patient_id');
    }

public function event()
    {
        return $this->hasOne(Event::class,'Event_id');
    }
    public function appointment()
    {
        return $this->belongsTo(Appointment::class,'Appointment_id');
    }


}