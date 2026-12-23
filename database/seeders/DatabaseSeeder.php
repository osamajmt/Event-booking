<?php

namespace Database\Seeders;

use App\DTO\EventData;
use App\Models\Event;
use App\Models\User;
use App\Services\EventService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(EventService $events): void
    {
        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->forceFill(['name' => 'Admin', 'password' => 'Admin@12345', 'role' => 'admin'])->save();

        User::firstOrCreate(['email' => 'user@example.com'], ['name' => 'Test User', 'password' => 'User@12345']);

        if (Event::exists()) {
            return;
        }

        foreach ([
            ['Web Engineering Conference', 'Main Auditorium', 14, 25, 40],
            ['Laravel Workshop', 'Lab 3', 21, 10, 20],
            ['University Seminar', 'Hall B', 30, 0, 60],
        ] as [$title, $place, $days, $price, $seats]) {
            $start = now()->addDays($days)->setTime(10, 0);
            $events->create(new EventData($title, "Sample event: $title.", $place,
                $start->toDateTimeString(), $start->copy()->addHours(3)->toDateTimeString(),
                (string) $price, Event::PUBLISHED, $seats), $admin->id);
        }
    }
}
