<?php

namespace App\Repositories;

use App\Models\Seat;
use App\Repositories\Contracts\SeatRepositoryInterface;
use Illuminate\Support\Collection;

class SeatRepository implements SeatRepositoryInterface
{
    public function eventIdOf(int $seatId): int
    {
        return Seat::findOrFail($seatId)->event_id;
    }

    /** SELECT ... FOR UPDATE: other transactions wait here until we commit. */
    public function lockForUpdate(int $seatId): Seat
    {
        return Seat::lockForUpdate()->findOrFail($seatId);
    }

    public function lockByEvent(int $eventId): Collection
    {
        return Seat::where('event_id', $eventId)->orderBy('id')->lockForUpdate()->get();
    }

    public function setStatus(Seat $seat, string $status): void
    {
        $seat->update(['status' => $status]);
    }

    public function createMany(int $eventId, array $seatNumbers): void
    {
        $now = now();
        Seat::insert(array_map(fn ($n) => [
            'event_id' => $eventId, 'seat_number' => $n, 'status' => Seat::AVAILABLE,
            'created_at' => $now, 'updated_at' => $now,
        ], $seatNumbers));
    }

    public function delete(array $ids): void
    {
        Seat::whereKey($ids)->delete();
    }
}
