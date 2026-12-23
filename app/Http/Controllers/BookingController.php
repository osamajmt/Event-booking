<?php

namespace App\Http\Controllers;

use App\DTO\PaymentData;
use App\Http\Requests\PaymentRequest;
use App\Models\Booking;
use App\Repositories\Contracts\BookingRepositoryInterface;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private BookingService $service) {}

    public function index(Request $request, BookingRepositoryInterface $bookings)
    {
        $this->service->releaseExpired();

        return view('bookings.index', ['bookings' => $bookings->paginateForUser($request->user()->id)]);
    }

    public function hold(Request $request, int $seat)
    {
        $booking = $this->service->hold($request->user()->id, $seat);

        return redirect()->route('bookings.pay', $booking);
    }

    public function showPayment(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status !== Booking::PENDING || $booking->isExpired()) {
            $this->service->releaseExpired();

            return redirect()->route('bookings.index')->with('error', 'This booking is no longer waiting for payment.');
        }

        return view('bookings.pay', ['booking' => $booking->load('seat.event')]);
    }

    public function pay(PaymentRequest $request, Booking $booking)
    {
        $eventId = $booking->seat->event_id;

        try {
            $this->service->pay($booking->id, $request->user()->id, PaymentData::fromArray($request->validated()));
        } catch (\App\Exceptions\BusinessException $e) {
            if ($e->status === 403) {
                throw $e;
            }

            return redirect()->route('events.show', $eventId)->with('error', $e->getMessage());
        }

        return redirect()->route('bookings.index')->with('success', 'Payment accepted. Your seat is booked.');
    }

    public function destroy(Request $request, Booking $booking)
    {
        $this->service->cancelPending($booking->id, $request->user()->id);

        return redirect()->route('bookings.index')->with('success', 'Booking cancelled and seat released.');
    }
}
