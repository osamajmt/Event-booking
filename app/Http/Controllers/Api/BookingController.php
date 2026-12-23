<?php

namespace App\Http\Controllers\Api;

use App\DTO\BookingDTO;
use App\DTO\PaymentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Repositories\Contracts\BookingRepositoryInterface;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private BookingService $service) {}

    public function index(Request $request, BookingRepositoryInterface $bookings)
    {
        $this->service->releaseExpired();
        $page = $bookings->paginateForUser($request->user()->id);

        return response()->json([
            'data' => collect($page->items())->map(fn ($b) => BookingDTO::fromModel($b)),
            'next_page_url' => $page->nextPageUrl(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['seat_id' => ['required', 'integer', 'exists:seats,id']]);
        $booking = $this->service->hold($request->user()->id, (int) $data['seat_id']);

        return response()->json(['data' => BookingDTO::fromModel($booking->load('seat.event'))], 201);
    }

    public function pay(PaymentRequest $request, int $booking)
    {
        $paid = $this->service->pay($booking, $request->user()->id, PaymentData::fromArray($request->validated()));

        return response()->json(['data' => BookingDTO::fromModel($paid->load('seat.event'))]);
    }
}
