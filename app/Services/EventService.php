<?php

namespace App\Services;

use App\DTO\EventData;
use App\Exceptions\BusinessException;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Seat;
use App\Repositories\Contracts\BookingRepositoryInterface;
use App\Repositories\Contracts\EventRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\SeatRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EventService
{
    private const PER_ROW = 10;

    public function __construct(
        private EventRepositoryInterface $events,
        private SeatRepositoryInterface $seats,
        private BookingRepositoryInterface $bookings,
        private PaymentRepositoryInterface $payments,
    ) {}

    public function create(EventData $data, int $adminId): Event
    {
        $event = DB::transaction(function () use ($data, $adminId) {
            $event = $this->events->create($data->attributes() + ['created_by' => $adminId]);
            $this->seats->createMany($event->id, $this->seatNumbers(0, $data->seatCount));

            return $event;
        });

        Log::info('event.created', ['event' => $event->id]);

        return $event;
    }

    public function update(int $eventId, EventData $data): void
    {
        DB::transaction(function () use ($eventId, $data) {
            $event = $this->events->lockForUpdate($eventId);
            $this->resize($event->id, $data->seatCount);

            if ($data->status === Event::CANCELLED) {
                $this->cancelBookings($event->id);
            } elseif ($data->status === Event::DRAFT && $this->bookings->forEvent($event->id)
                ->contains(fn ($b) => $b->status !== Booking::CANCELLED)) {
                throw new BusinessException('An event with active bookings cannot go back to draft.');
            }

            $this->events->update($event, $data->attributes());
        }, 3);

        Log::info('event.updated', ['event' => $eventId, 'status' => $data->status]);
    }

    public function delete(int $eventId): void
    {
        DB::transaction(function () use ($eventId) {
            $event = $this->events->lockForUpdate($eventId);
            $bookings = $this->bookings->forEvent($event->id);

            if ($bookings->contains(fn ($b) => $b->status !== Booking::CANCELLED)) {
                throw new BusinessException('This event has active bookings. Set its status to "cancelled" instead.');
            }
            if ($bookings->flatMap->payments->contains(fn ($p) => $p->status !== Payment::FAILED)) {
                throw new BusinessException('This event has payment history and must be kept.');
            }

            $this->bookings->deleteForEvent($event->id);
            $this->seats->delete($this->seats->lockByEvent($event->id)->pluck('id')->all());
            $this->events->delete($event);
        }, 3);

        Log::warning('event.deleted', ['event' => $eventId]);
    }

    /** Cancelling an event cancels its bookings and refunds the paid ones. */
    private function cancelBookings(int $eventId): void
    {
        $seats = $this->seats->lockByEvent($eventId)->keyBy('id');

        foreach ($this->bookings->forEvent($eventId) as $booking) {
            if ($booking->status === Booking::CANCELLED) {
                continue;
            }
            $this->payments->refundForBooking($booking->id);
            $this->bookings->setStatus($booking, Booking::CANCELLED);
            $this->seats->setStatus($seats[$booking->seat_id], Seat::AVAILABLE);
        }
    }

    private function resize(int $eventId, int $wanted): void
    {
        $seats = $this->seats->lockByEvent($eventId);
        $current = $seats->count();

        if ($wanted > $current) {
            $this->seats->createMany($eventId, $this->seatNumbers($current, $wanted));
        } elseif ($wanted < $current) {
            $extra = $seats->slice($wanted);
            $ids = $extra->pluck('id')->all();

            if ($extra->contains(fn ($s) => $s->status !== Seat::AVAILABLE) || $this->bookings->seatIdsWithHistory($ids)) {
                throw new BusinessException('Cannot remove seats that are taken or have booking history.');
            }
            $this->seats->delete($ids);
        }
    }

    /** A1..A10, B1..B10, ... Z10, AA1 ... */
    private function seatNumbers(int $from, int $to): array
    {
        $numbers = [];
        for ($i = $from; $i < $to; $i++) {
            $row = intdiv($i, self::PER_ROW);
            $letters = ($row >= 26 ? chr(64 + intdiv($row, 26)) : '').chr(65 + $row % 26);
            $numbers[] = $letters.($i % self::PER_ROW + 1);
        }

        return $numbers;
    }
}
