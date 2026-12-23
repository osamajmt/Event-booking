<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'method' => ['required', 'in:mock_card,cash,wallet'],
            'outcome' => ['required', 'in:success,fail'],
        ];
    }
}
