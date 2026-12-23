@extends('layout')
@section('title', 'My bookings')
@section('content')
<h1>My bookings</h1>
<div class="scroll"><table>
    <tr><th>Code</th><th>Event</th><th>Seat</th><th>Amount</th><th>Status</th><th></th></tr>
    @forelse ($bookings as $b)
        <tr>
            <td>{{ $b->booking_code }}</td><td>{{ $b->seat->event->title }}</td><td>{{ $b->seat->seat_number }}</td>
            <td>${{ $b->total_amount }}</td><td><span class="tag {{ $b->status }}">{{ $b->status }}</span></td>
            <td>@if ($b->status === 'pending')<a href="{{ route('bookings.pay', $b) }}">Pay</a>@endif</td>
        </tr>
    @empty
        <tr><td colspan="6">No bookings yet. <a href="{{ route('events.index') }}">Find an event</a>.</td></tr>
    @endforelse
</table></div>
@include('pager', ['page' => $bookings])
@endsection
