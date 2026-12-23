<?php

namespace App\Console\Commands;

use App\DTO\EventData;
use App\Models\Event;
use App\Models\Seat;
use App\Models\User;
use App\Services\BookingService;
use App\Services\EventService;
use Illuminate\Console\Command;
use Illuminate\Process\Pool;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

/** The required scenario: 50 users, 10 seats, at the same moment. */
class StressBooking extends Command
{
    protected $signature = 'booking:stress {--users=50} {--seats=10}';
    protected $description = 'Start many parallel PHP processes that all try to book at once';

    public function handle(EventService $events): int
    {
        $users = (int) $this->option('users');
        $seatCount = (int) $this->option('seats');
        $tag = 'stress-'.Str::lower(Str::random(6));

        $people = collect(range(1, $users))->map(fn ($i) => User::create([
            'name' => "Stress $i", 'email' => "$tag-$i@example.test", 'password' => Str::random(20),
        ]));
        $start = now()->addDay();
        $event = $events->create(new EventData($tag, null, 'Test', $start->toDateTimeString(),
            $start->copy()->addHour()->toDateTimeString(), '1', Event::PUBLISHED, $seatCount), $people[0]->id);
        $seatIds = $event->seats()->pluck('id');

        $go = microtime(true) + max(5, $users * 0.15); // all processes wait for this moment
        $this->info("Starting $users processes for $seatCount seats...");

        $results = Process::concurrently(function (Pool $pool) use ($people, $seatIds, $go) {
            foreach ($people as $i => $user) {
                $pool->path(base_path())->forever()->command([
                    PHP_BINARY, 'artisan', 'booking:attempt', (string) $user->id,
                    (string) $seatIds[$i % $seatIds->count()], (string) $go,
                ]);
            }
        });

        $output = collect($results->collect())->map(fn ($r) => trim($r->output()));
        $won = $output->filter(fn ($o) => $o === 'OK')->count();
        $lost = $output->filter(fn ($o) => $o === 'TAKEN')->count();
        $reserved = Seat::where('event_id', $event->id)->where('status', Seat::RESERVED)->count();
        $doubles = DB::table('bookings')->whereIn('seat_id', $seatIds)->where('status', '!=', 'cancelled')
            ->select('seat_id')->groupBy('seat_id')->havingRaw('count(*) > 1')->get()->count();

        $this->table(['Succeeded', 'Rejected', 'Errors', 'Seats reserved', 'Double bookings'],
            [[$won, $lost, $users - $won - $lost, $reserved, $doubles]]);
        $output->reject(fn ($o) => in_array($o, ['OK', 'TAKEN']))->take(3)->each(fn ($o) => $this->error($o));

        // Remove the test data.
        DB::table('bookings')->whereIn('seat_id', $seatIds)->delete();
        Seat::whereKey($seatIds)->delete();
        $event->delete();
        User::whereKey($people->pluck('id'))->delete();

        $ok = $won === min($users, $seatCount) && $won + $lost === $users && $doubles === 0;
        $ok ? $this->info('PASSED') : $this->error('FAILED');

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
