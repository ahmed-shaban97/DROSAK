<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subscription_id' => ['required', 'exists:subscriptions,id'],
            'amount'          => ['required', 'numeric', 'max:999999'],
            'payment_date'    => ['required', 'date'],
            'notes'           => ['nullable', 'string', 'max:500'],
            'receipt_path'    => ['nullable', 'string', 'max:1000'],
        ];
    }
}
