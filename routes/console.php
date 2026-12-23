<?php

use App\Services\BookingService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('booking:release-expired', function (BookingService $bookings) {
    $this->info('Released: '.$bookings->releaseExpired());
})->purpose('Free seats whose payment window has passed');

Schedule::command('booking:release-expired')->everyMinute()->withoutOverlapping();
