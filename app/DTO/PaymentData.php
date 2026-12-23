<?php

namespace App\DTO;

final readonly class PaymentData
{
    public function __construct(public string $method, public bool $simulateSuccess) {}

    public static function fromArray(array $d): self
    {
        return new self($d['method'], $d['outcome'] === 'success');
    }
}
