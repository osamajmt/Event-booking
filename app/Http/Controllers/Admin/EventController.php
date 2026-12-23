<?php

namespace App\Http\Controllers\Admin;

use App\DTO\EventData;
use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Repositories\Contracts\EventRepositoryInterface;
use App\Services\EventService;

class EventController extends Controller
{
    public function __construct(private EventService $service) {}

    public function index(EventRepositoryInterface $events)
    {
        return view('admin.events', ['events' => $events->paginateAll()]);
    }

    public function create() { return view('admin.event-form', ['event' => new Event]); }

    public function edit(Event $event) { return view('admin.event-form', ['event' => $event->loadCount('seats')]); }

    public function store(EventRequest $request)
    {
        $this->service->create(EventData::fromArray($request->validated()), $request->user()->id);

        return redirect()->route('admin.events.index')->with('success', 'Event added.');
    }

    public function update(EventRequest $request, Event $event)
    {
        $this->service->update($event->id, EventData::fromArray($request->validated()));

        return redirect()->route('admin.events.index')->with('success', 'Event saved.');
    }

    public function destroy(Event $event)
    {
        $this->service->delete($event->id);

        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }
}
