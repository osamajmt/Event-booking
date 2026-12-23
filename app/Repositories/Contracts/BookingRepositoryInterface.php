<?php

namespace App\Repositories\Contracts;

use App\Models\Booking;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Collection;

interface BookingRepositoryInterface
{
    public function create(array $attributes): Booking;
    public function find(int $id): Booking;
    public function lockForUpdate(int $id): Booking;
    public function activeForSeat(int $seatId): ?Booking;
    public function setStatus(Booking $booking, string $status): void;
    public function expiredPendingIds(?int $eventId = null): Collection;
    public function paginateForUser(int $userId): Paginator;
    public function paginateAll(): Paginator;
    public function forEvent(int $eventId): Collection;
    public function seatIdsWithHistory(array $seatIds): array;
    public function deleteForEvent(int $eventId): void;
    public function countConfirmed(): int;
}
