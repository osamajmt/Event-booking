@extends('layout')
@section('title', $event->exists ? 'Edit event' : 'Add event')
@section('content')
<form method="post" class="panel" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}">
    @csrf @if ($event->exists) @method('PUT') @endif
    <h1>{{ $event->exists ? 'Edit event' : 'Add event' }}</h1>
    <label>Title <input name="title" value="{{ old('title', $event->title) }}" required></label>
    <label>Description <textarea name="description" rows="4">{{ old('description', $event->description) }}</textarea></label>
    <label>Location <input name="location" value="{{ old('location', $event->location) }}" required></label>
    <label>Starts <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required></label>
    <label>Ends <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" required></label>
    <label>Price <input type="number" name="price" min="0" step="0.01" value="{{ old('price', $event->price) }}" required></label>
    <label>Number of seats <input type="number" name="seat_count" min="1" max="{{ config('booking.max_seats') }}" value="{{ old('seat_count', $event->seats_count) }}" required></label>
    <label>Status
        <select name="status">@foreach (['draft', 'published', 'cancelled'] as $s)<option value="{{ $s }}" @selected(old('status', $event->status) === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
    </label>
    <p>Setting the status to cancelled cancels all bookings and refunds paid ones.</p>
    <button>Save event</button>
</form>
@endsection
