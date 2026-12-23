<?php

namespace App\Repositories\Contracts;

use App\Models\Seat;
use Illuminate\Support\Collection;

interface SeatRepositoryInterface
{
    public function eventIdOf(int $seatId): int;
    public function lockForUpdate(int $seatId): Seat;
    public function lockByEvent(int $eventId): Collection;
    public function setStatus(Seat $seat, string $status): void;
    public function createMany(int $eventId, array $seatNumbers): void;
    public function delete(array $ids): void;
}
