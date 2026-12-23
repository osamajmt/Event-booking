<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repositories\Contracts\BookingRepositoryInterface;
use App\Repositories\Contracts\EventRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Services\BookingService;

class DashboardController extends Controller
{
    public function __construct(
        private BookingRepositoryInterface $bookingRepo,
        private PaymentRepositoryInterface $payments,
    ) {}

    public function index(EventRepositoryInterface $events, BookingService $service)
    {
        $service->releaseExpired();

        return view('admin.dashboard', ['stats' => [
            'Events' => $events->count(),
            'Users' => User::count(),
            'Confirmed bookings' => $this->bookingRepo->countConfirmed(),
            'Successful payments' => $this->payments->countSuccessful(),
            'Revenue' => number_format($this->payments->revenue(), 2),
        ]]);
    }

    public function bookings() { return view('admin.bookings', ['bookings' => $this->bookingRepo->paginateAll()]); }
    public function payments() { return view('admin.payments', ['payments' => $this->payments->paginateAll()]); }
}
