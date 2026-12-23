@extends('layout')
@section('content')
<h1>Upcoming events</h1>
@forelse ($events as $event)
    <article class="ticket">
        <div class="date"><strong>{{ $event->starts_at->format('d') }}</strong>{{ $event->starts_at->format('M Y') }}</div>
        <div class="info">
            <h2><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h2>
            <p>{{ $event->location }}, {{ $event->starts_at->format('H:i') }}</p>
        </div>
        <div class="stub">
            <strong>{{ $event->price > 0 ? '$'.$event->price : 'Free' }}</strong>
            <span>{{ $event->available_seats_count }} of {{ $event->seats_count }} seats left</span>
        </div>
    </article>
@empty
    <p>No events are open yet. Check back soon.</p>
@endforelse
@include('pager', ['page' => $events])
@endsection
