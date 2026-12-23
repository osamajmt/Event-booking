@extends('layout')
@section('title', 'All bookings')
@section('content')
<h1>All bookings</h1>
<div class="scroll"><table>
    <tr><th>Code</th><th>User</th><th>Event</th><th>Seat</th><th>Amount</th><th>Status</th><th>Reserved at</th></tr>
    @foreach ($bookings as $b)
        <tr><td>{{ $b->booking_code }}</td><td>{{ $b->user->email }}</td><td>{{ $b->seat->event->title }}</td><td>{{ $b->seat->seat_number }}</td>
            <td>${{ $b->total_amount }}</td><td><span class="tag {{ $b->status }}">{{ $b->status }}</span></td><td>{{ $b->reserved_at }}</td></tr>
    @endforeach
</table></div>
@include('pager', ['page' => $bookings])
@endsection
