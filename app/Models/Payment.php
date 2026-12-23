<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const SUCCESS = 'success';
    public const FAILED = 'failed';
    public const REFUNDED = 'refunded';

    protected $fillable = ['booking_id', 'amount', 'method', 'status', 'transaction_ref', 'paid_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    public function booking() { return $this->belongsTo(Booking::class); }
}
