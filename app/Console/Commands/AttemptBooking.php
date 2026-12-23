<?php

namespace App\Console\Commands;

use App\Exceptions\BusinessException;
use App\Services\BookingService;
use Illuminate\Console\Command;

/** One competing user; used by booking:stress. */
class AttemptBooking extends Command
{
    protected $signature = 'booking:attempt {user} {seat} {at}';
    protected $hidden = true;

    public function handle(BookingService $bookings): int
    {
        while (microtime(true) < (float) $this->argument('at')) {
            usleep(1000);
        }

        try {
            $bookings->hold((int) $this->argument('user'), (int) $this->argument('seat'));
            $this->line('OK');
        } catch (BusinessException) {
            $this->line('TAKEN');
        }

        return self::SUCCESS;
    }
}
