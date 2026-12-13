<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

public function rules(): array
{
    return [
        'subscription_id' => [
            'required',
            Rule::exists('subscriptions', 'id')->whereNull('deleted_at'),
        ],
        'amount'       => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999.99'],
        'payment_date' => ['required', 'date', 'before_or_equal:today'],
        'notes'        => ['nullable', 'string', 'max:500'],
        'receipt_path' => ['nullable', 'url:http,https', 'max:1000'],
    ];
}
}