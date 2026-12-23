<?php

namespace App\Repositories;

use App\Models\Booking;
use App\Models\Payment;
use App\Repositories\Contracts\BookingRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Collection;

class BookingRepository implements BookingRepositoryInterface
{
    private function ofEvent(int $eventId)
    {
        return Booking::whereHas('seat', fn ($q) => $q->where('event_id', $eventId));
    }

    public function create(array $attributes): Booking { return Booking::create($attributes); }
    public function find(int $id): Booking { return Booking::with('seat.event')->findOrFail($id); }
    public function lockForUpdate(int $id): Booking { return Booking::lockForUpdate()->findOrFail($id); }

    // No lock here: the caller already locked the seat row, and locking a missing
    // booking would take index gap locks that deadlock neighbouring seats.
    public function activeForSeat(int $seatId): ?Booking
    {
        return Booking::where('seat_id', $seatId)
            ->whereIn('status', [Booking::PENDING, Booking::CONFIRMED])->first();
    }

    public function setStatus(Booking $booking, string $status): void
    {
        $booking->update(['status' => $status]);
    }

    public function expiredPendingIds(?int $eventId = null): Collection
    {
        return ($eventId ? $this->ofEvent($eventId) : Booking::query())
            ->where('status', Booking::PENDING)->where('expires_at', '<=', now())->pluck('id');
    }

    public function paginateForUser(int $userId): Paginator
    {
        return Booking::with('seat.event')->where('user_id', $userId)->latest('id')->simplePaginate(15);
    }

    public function paginateAll(): Paginator
    {
        return Booking::with(['seat.event', 'user'])->latest('id')->simplePaginate(20);
    }

    public function forEvent(int $eventId): Collection
    {
        return $this->ofEvent($eventId)->with('payments')->lockForUpdate()->get();
    }

    public function seatIdsWithHistory(array $seatIds): array
    {
        return Booking::whereIn('seat_id', $seatIds)->distinct()->pluck('seat_id')->all();
    }

    public function deleteForEvent(int $eventId): void
    {
        $ids = $this->ofEvent($eventId)->pluck('id');
        Payment::whereIn('booking_id', $ids)->delete();
        Booking::whereKey($ids)->delete();
    }

    public function countConfirmed(): int { return Booking::where('status', Booking::CONFIRMED)->count(); }
}
