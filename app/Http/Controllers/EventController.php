<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Repositories\Contracts\EventRepositoryInterface;
use App\Services\BookingService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(EventRepositoryInterface $events)
    {
        return view('events.index', ['events' => $events->paginatePublished()]);
    }

    public function show(Request $request, Event $event, EventRepositoryInterface $events, BookingService $bookings)
    {
        abort_if($event->status !== Event::PUBLISHED && ! $request->user()?->isAdmin(), 404);
        $bookings->releaseExpired($event->id);

        return view('events.show', ['event' => $events->withSeats($event)]);
    }
}
