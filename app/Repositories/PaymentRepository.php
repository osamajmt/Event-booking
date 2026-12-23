<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function create(array $attributes): Payment { return Payment::create($attributes); }

    public function refundForBooking(int $bookingId): void
    {
        Payment::where('booking_id', $bookingId)->where('status', Payment::SUCCESS)
            ->update(['status' => Payment::REFUNDED]);
    }

    public function paginateAll(): Paginator
    {
        return Payment::with(['booking.user', 'booking.seat.event'])->latest('id')->simplePaginate(20);
    }

    public function countSuccessful(): int { return Payment::where('status', Payment::SUCCESS)->count(); }
    public function revenue(): float { return (float) Payment::where('status', Payment::SUCCESS)->sum('amount'); }
}
