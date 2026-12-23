@extends('layout')
@section('title', 'Payment')
@section('content')
<div class="panel narrow">
    <h1>Pay for seat {{ $booking->seat->seat_number }}</h1>
    <p>{{ $booking->seat->event->title }}: <strong>${{ $booking->total_amount }}</strong></p>
    <p>Seat held for <strong id="left">5:00</strong></p>

    <form method="post" action="{{ route('bookings.pay', $booking) }}">@csrf
        <label>Payment method
            <select name="method">
                <option value="mock_card">Card (demo)</option>
                <option value="wallet">Wallet (demo)</option>
                <option value="cash">Cash (demo)</option>
            </select>
        </label>
        <label>Simulated result
            <select name="outcome"><option value="success">Payment succeeds</option><option value="fail">Payment fails</option></select>
        </label>
        <button>Pay now</button>
    </form>
    <form method="post" action="{{ route('bookings.destroy', $booking) }}">@csrf @method('DELETE')<button class="link">Cancel and release the seat</button></form>
</div>
<script>
let seconds = {{ max(0, (int) now()->diffInSeconds($booking->expires_at)) }};
const out = document.getElementById('left');
(function tick() {
    out.textContent = seconds > 0 ? `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}` : 'no longer (time ran out)';
    if (seconds-- > 0) setTimeout(tick, 1000);
})();
</script>
@endsection
