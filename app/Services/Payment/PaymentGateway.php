<?php

namespace App\Services\Payment;

use App\DTO\PaymentData;

interface PaymentGateway
{
    /** Returns a transaction reference, or null when the payment is declined. */
    public function charge(string $amount, PaymentData $data): ?string;
}
