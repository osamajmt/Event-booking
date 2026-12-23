<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const PENDING = 'pending';
    public const CONFIRMED = 'confirmed';
    public const CANCELLED = 'cancelled';

    protected $fillable = ['user_id', 'seat_id', 'booking_code', 'total_amount', 'status', 'reserved_at', 'expires_at'];

    protected function casts(): array
    {
        return ['total_amount' => 'decimal:2', 'reserved_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function seat() { return $this->belongsTo(Seat::class); }
    public function payments() { return $this->hasMany(Payment::class); }

    public function isExpired(): bool
    {
        return $this->status === self::PENDING && $this->expires_at->isPast();
    }
}
