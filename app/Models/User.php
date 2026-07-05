<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // The attributes that are mass assignable.
   
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $casts = [
        'name' => 'string',
        'username' => 'string',
        'email' => 'string',
        'password' => 'string',
        'email_verified_at' => 'datetime',
        'role' => 'string',
    

    ];

  
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Organiser has many events

    public function organisedEvents()
    {
        return $this->hasMany(Event::class, 'organiser_id');
    }

    // Attendee has many bookings

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'attendee_id');
    }

    // Attendee belongs to many events through bookings
    
    public function bookedEvents()
    {
        return $this->belongsToMany(Event::class, 'bookings', 'attendee_id', 'event_id')->withTimestamps();
    }

}
