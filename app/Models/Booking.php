<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',      
        'tickets',      
        'status',
    ];

    protected $casts = [
        'event_id'   => 'integer',
        'user_id'    => 'integer', 
        'tickets'    => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Booking belongs to an Event
     
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // Booking belongs to a User (attendee)
     
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
