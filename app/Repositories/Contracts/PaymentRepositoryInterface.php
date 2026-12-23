<?php

namespace App\Repositories\Contracts;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\Paginator;

interface PaymentRepositoryInterface
{
    public function create(array $attributes): Payment;
    public function refundForBooking(int $bookingId): void;
    public function paginateAll(): Paginator;
    public function countSuccessful(): int;
    public function revenue(): float;
}
