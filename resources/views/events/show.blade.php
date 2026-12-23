@extends('layout')
@section('title', $event->title)
@section('content')
<h1>{{ $event->title }}</h1>
<p>{{ $event->location }}, {{ $event->starts_at->format('D d M Y, H:i') }} to {{ $event->ends_at->format('H:i') }}. {{ $event->price > 0 ? '$'.$event->price.' per seat' : 'Free' }}.</p>
<p>{{ $event->description }}</p>

<section class="hall">
    <div class="stage">Stage</div>
    <div class="legend"><span class="available">Available</span><span class="reserved">Waiting for payment</span><span class="booked">Booked</span></div>

    @guest<p><a href="{{ route('login') }}">Log in</a> to book a seat.</p>@endguest
    @unless ($event->isBookable())<p>Booking is closed for this event.</p>@endunless

    <p id="seat-message" role="status"></p>
    <form method="post" id="hold" class="seats">@csrf
        @foreach ($event->seats as $seat)
            <button type="submit" class="seat {{ $seat->status }}" data-id="{{ $seat->id }}" data-number="{{ $seat->seat_number }}"
                    formaction="{{ route('seats.hold', $seat->id) }}">{{ $seat->seat_number }}</button>
        @endforeach
    </form>
</section>

<script>
const form = document.getElementById('hold');
const message = document.getElementById('seat-message');
const canBook = @json(auth()->check() && $event->isBookable());

form.addEventListener('click', e => {
    const seat = e.target.closest('.seat');
    if (!seat) return;
    if (!seat.classList.contains('available')) {
        e.preventDefault();
        message.textContent = `Seat ${seat.dataset.number} is already taken. Choose a green seat.`;
    } else if (!canBook) {
        e.preventDefault();
        message.textContent = 'Log in while booking is open to choose a seat.';
    }
});

@if ($event->status === 'published')
// Keep the colours current while other people are booking.
setInterval(async () => {
    const res = await fetch(@json(url('/api/events/'.$event->id)), {headers: {Accept: 'application/json'}});
    if (!res.ok) return;
    for (const s of (await res.json()).data.seats) {
        const el = form.querySelector(`[data-id="${s.id}"]`);
        if (el) el.className = `seat ${s.status}`;
    }
}, 5000);
@endif
</script>
@endsection
