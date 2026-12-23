<?php

namespace App\Repositories;

use App\Models\Event;
use App\Models\Seat;
use App\Repositories\Contracts\EventRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;

class EventRepository implements EventRepositoryInterface
{
    private function counted()
    {
        return Event::query()->withCount([
            'seats',
            'seats as available_seats_count' => fn ($q) => $q->where('status', Seat::AVAILABLE),
        ]);
    }

    public function paginatePublished(int $perPage = 12): Paginator
    {
        return $this->counted()->where('status', Event::PUBLISHED)->where('starts_at', '>', now())
            ->orderBy('starts_at')->simplePaginate($perPage);
    }

    public function paginateAll(int $perPage = 15): Paginator
    {
        return $this->counted()->latest('id')->simplePaginate($perPage);
    }

    public function withSeats(Event $event): Event
    {
        return $event->load(['seats' => fn ($q) => $q->orderBy('id')]);
    }

    public function lockForUpdate(int $id): Event { return Event::lockForUpdate()->findOrFail($id); }
    public function lockShared(int $id): Event { return Event::sharedLock()->findOrFail($id); }
    public function create(array $attributes): Event { return Event::create($attributes); }
    public function update(Event $event, array $attributes): void { $event->update($attributes); }
    public function delete(Event $event): void { $event->delete(); }
    public function count(): int { return Event::count(); }
}
