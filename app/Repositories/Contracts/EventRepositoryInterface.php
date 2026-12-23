<?php

namespace App\Repositories\Contracts;

use App\Models\Event;
use Illuminate\Contracts\Pagination\Paginator;

interface EventRepositoryInterface
{
    public function paginatePublished(int $perPage = 12): Paginator;
    public function paginateAll(int $perPage = 15): Paginator;
    public function withSeats(Event $event): Event;
    public function lockForUpdate(int $id): Event;
    public function lockShared(int $id): Event;
    public function create(array $attributes): Event;
    public function update(Event $event, array $attributes): void;
    public function delete(Event $event): void;
    public function count(): int;
}
