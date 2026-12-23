<?php

namespace App\DTO;

final readonly class EventData
{
    public function __construct(
        public string $title,
        public ?string $description,
        public string $location,
        public string $startsAt,
        public string $endsAt,
        public string $price,
        public string $status,
        public int $seatCount,
    ) {}

    public static function fromArray(array $d): self
    {
        return new self($d['title'], $d['description'] ?? null, $d['location'], $d['starts_at'],
            $d['ends_at'], (string) $d['price'], $d['status'], (int) $d['seat_count']);
    }

    public function attributes(): array
    {
        return [
            'title' => $this->title, 'description' => $this->description, 'location' => $this->location,
            'starts_at' => $this->startsAt, 'ends_at' => $this->endsAt,
            'price' => $this->price, 'status' => $this->status,
        ];
    }
}
