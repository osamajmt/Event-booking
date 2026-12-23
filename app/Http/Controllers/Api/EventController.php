<?php

namespace App\Http\Controllers\Api;

use App\DTO\EventDTO;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Repositories\Contracts\EventRepositoryInterface;
use App\Services\BookingService;

class EventController extends Controller
{
    public function index(EventRepositoryInterface $events)
    {
        $page = $events->paginatePublished(20);

        return response()->json([
            'data' => collect($page->items())->map(fn ($e) => EventDTO::fromModel($e)),
            'next_page_url' => $page->nextPageUrl(),
        ]);
    }

    public function show(Event $event, EventRepositoryInterface $events, BookingService $bookings)
    {
        abort_if($event->status !== Event::PUBLISHED, 404);
        $bookings->releaseExpired($event->id);

        return response()->json(['data' => EventDTO::fromModel($events->withSeats($event), true)]);
    }
}
