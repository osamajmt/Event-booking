<?php

namespace App\DTO;

use App\Models\Booking;

/** What the API sends out, so database columns are never exposed by accident. */
final readonly class BookingDTO
{
    public static function fromModel(Booking $b): array
    {
        return [
            'id' => $b->id,
            'code' => $b->booking_code,
            'status' => $b->status,
            'event' => $b->seat->event->title,
            'seat' => $b->seat->seat_number,
            'amount' => $b->total_amount,
            'expires_at' => $b->status === Booking::PENDING ? $b->expires_at->toIso8601String() : null,
        ];
    }
}
