<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    public const AVAILABLE = 'available';
    public const RESERVED = 'reserved';
    public const BOOKED = 'booked';

    protected $fillable = ['event_id', 'seat_number', 'status'];

    public function event() { return $this->belongsTo(Event::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
}
