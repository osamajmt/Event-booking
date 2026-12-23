<?php

namespace App\Services;

use App\DTO\PaymentData;
use App\Exceptions\BusinessException;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Seat;
use App\Repositories\Contracts\BookingRepositoryInterface;
use App\Repositories\Contracts\EventRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\SeatRepositoryInterface;
use App\Services\Payment\PaymentGateway;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/*
 * Pessimistic concurrency control.
 * Every transaction locks rows in the same order (event -> seat -> booking),
 * which avoids deadlocks. The second argument of DB::transaction() retries
 * the work if the database still reports one.
 */
class BookingService
{
    public function __construct(
        private EventRepositoryInterface $events,
        private SeatRepositoryInterface $seats,
        private BookingRepositoryInterface $bookings,
        private PaymentRepositoryInterface $payments,
        private PaymentGateway $gateway,
    ) {}

    /** Step 1: hold a seat for a few minutes while the user pays. */
    public function hold(int $userId, int $seatId): Booking
    {
        $eventId = $this->seats->eventIdOf($seatId);

        try {
            $booking = DB::transaction(function () use ($userId, $seatId, $eventId) {
                $event = $this->events->lockShared($eventId);
                $seat = $this->seats->lockForUpdate($seatId); // everyone else waits here

                if (! $event->isBookable()) {
                    throw new BusinessException('This event is not open for booking.');
                }

                $active = $this->bookings->activeForSeat($seat->id);
                if ($active?->isExpired()) {
                    $this->release($active, $seat);
                    $active = null;
                }

                if ($active || $seat->status !== Seat::AVAILABLE) {
                    throw new BusinessException("Seat {$seat->seat_number} is already taken.");
                }

                $booking = $this->bookings->create([
                    'user_id' => $userId,
                    'seat_id' => $seat->id,
                    'booking_code' => 'BK-'.Str::upper(Str::random(10)),
                    'total_amount' => $event->price,
                    'status' => Booking::PENDING,
                    'reserved_at' => now(),
                    'expires_at' => now()->addMinutes(config('booking.hold_minutes')),
                ]);
                $this->seats->setStatus($seat, Seat::RESERVED);

                return $booking;
            }, 3);
        } catch (UniqueConstraintViolationException) {
            // Last line of defence: the unique index on active_seat_id.
            throw new BusinessException('This seat is already taken.');
        }

        Log::info('booking.held', ['booking' => $booking->id, 'seat' => $seatId, 'user' => $userId]);

        return $booking;
    }

    /** Step 2: pay. Payment, booking and seat change together or not at all. */
    public function pay(int $bookingId, int $userId, PaymentData $data): Booking
    {
        [$outcome, $booking] = $this->locked($bookingId, $userId, function (Booking $booking, Seat $seat) use ($data) {
            if ($booking->status !== Booking::PENDING) {
                throw new BusinessException('This booking is no longer waiting for payment.');
            }
            if ($booking->isExpired()) {
                $this->release($booking, $seat);

                return 'expired'; // returned, not thrown, so the release is committed
            }

            $reference = $this->gateway->charge($booking->total_amount, $data);
            $this->payments->create([
                'booking_id' => $booking->id,
                'amount' => $booking->total_amount,
                'method' => $data->method,
                'status' => $reference ? Payment::SUCCESS : Payment::FAILED,
                'transaction_ref' => $reference,
                'paid_at' => $reference ? now() : null,
            ]);

            if (! $reference) {
                $this->release($booking, $seat);

                return 'failed';
            }

            $this->bookings->setStatus($booking, Booking::CONFIRMED);
            $this->seats->setStatus($seat, Seat::BOOKED);

            return 'paid';
        });

        Log::info("payment.$outcome", ['booking' => $bookingId, 'user' => $userId]);

        return match ($outcome) {
            'paid' => $booking,
            'failed' => throw new BusinessException('Payment failed. The booking was cancelled and the seat is free again.', 402),
            'expired' => throw new BusinessException('Your hold expired, so the seat was released.', 410),
        };
    }

    public function cancelPending(int $bookingId, int $userId): void
    {
        $this->locked($bookingId, $userId, function (Booking $booking, Seat $seat) {
            if ($booking->status !== Booking::PENDING) {
                throw new BusinessException('Only unpaid bookings can be cancelled.');
            }
            $this->release($booking, $seat);
        });

        Log::info('booking.cancelled', ['booking' => $bookingId, 'user' => $userId]);
    }

    /** Frees seats whose 5 minutes passed (browser closed, user left, ...). */
    public function releaseExpired(?int $eventId = null): int
    {
        $released = 0;

        foreach ($this->bookings->expiredPendingIds($eventId) as $id) {
            $released += $this->locked($id, null, function (Booking $booking, Seat $seat) {
                if (! $booking->isExpired()) {
                    return 0; // someone else handled it first
                }
                $this->release($booking, $seat);
                Log::info('booking.expired', ['booking' => $booking->id]);

                return 1;
            })[0];
        }

        return $released;
    }

    /** Runs $work with the event, seat and booking rows locked. */
    private function locked(int $bookingId, ?int $userId, callable $work): array
    {
        $found = $this->bookings->find($bookingId);
        if ($userId !== null && $found->user_id !== $userId) {
            throw new BusinessException('This booking is not yours.', 403);
        }

        return DB::transaction(function () use ($found, $work) {
            $this->events->lockShared($found->seat->event_id);
            $seat = $this->seats->lockForUpdate($found->seat_id);
            $booking = $this->bookings->lockForUpdate($found->id);

            return [$work($booking, $seat), $booking];
        }, 3);
    }

    private function release(Booking $booking, Seat $seat): void
    {
        $this->bookings->setStatus($booking, Booking::CANCELLED);
        $this->seats->setStatus($seat, Seat::AVAILABLE);
    }
}
