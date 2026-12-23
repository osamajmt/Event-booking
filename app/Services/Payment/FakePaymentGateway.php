<?php

namespace App\Services\Payment;

use App\DTO\PaymentData;
use Illuminate\Support\Str;

class FakePaymentGateway implements PaymentGateway
{
    public function charge(string $amount, PaymentData $data): ?string
    {
        return $data->simulateSuccess ? 'TXN-'.Str::ulid() : null;
    }
}
