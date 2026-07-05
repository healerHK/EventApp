<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organiser_id',
        'title',
        'description',
        'location',
        'event_date',
        'capacity',
        'image'
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'capacity' => 'integer',
        'organiser_id' => 'integer',
        'title' => 'string',
        'description' => 'string',
        'location' => 'string',
    ];

    //Event belongs to an organiser (organiser role)
     
    public function organiser()
    {
        return $this->belongsTo(User::class, 'organiser_id');
    }

    //Event has many bookings
    
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Event has many attendees through bookings
     
    public function attendees()
    {
        return $this->belongsToMany(User::class, 'bookings', 'event_id', 'attendee_id');
    }

    // Event belongs to many categories
     
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
