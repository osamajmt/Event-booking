<?php

namespace App\DTO;

use App\Models\Event;

final readonly class EventDTO
{
    public static function fromModel(Event $e, bool $withSeats = false): array
    {
        $data = [
            'id' => $e->id,
            'title' => $e->title,
            'description' => $e->description,
            'location' => $e->location,
            'starts_at' => $e->starts_at->toIso8601String(),
            'ends_at' => $e->ends_at->toIso8601String(),
            'price' => $e->price,
        ];

        if ($withSeats) {
            $data['seats'] = $e->seats->map(fn ($s) => ['id' => $s->id, 'number' => $s->seat_number, 'status' => $s->status])->all();
        } else {
            $data['available_seats'] = $e->available_seats_count;
        }

        return $data;
    }
}
