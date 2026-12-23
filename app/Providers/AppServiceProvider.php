<?php

namespace App\Providers;

use App\Repositories;
use App\Repositories\Contracts;
use App\Services\Payment\FakePaymentGateway;
use App\Services\Payment\PaymentGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Swap an implementation here without touching services or controllers. */
    public array $bindings = [
        Contracts\EventRepositoryInterface::class => Repositories\EventRepository::class,
        Contracts\SeatRepositoryInterface::class => Repositories\SeatRepository::class,
        Contracts\BookingRepositoryInterface::class => Repositories\BookingRepository::class,
        Contracts\PaymentRepositoryInterface::class => Repositories\PaymentRepository::class,
        PaymentGateway::class => FakePaymentGateway::class,
    ];

    public function boot(): void
    {
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip()));
        RateLimiter::for('booking', fn (Request $r) => Limit::perMinute(30)->by((string) $r->user()?->id ?: $r->ip()));
    }
}
