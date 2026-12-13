<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRefundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $payment = $this->route('payment');

        return [
            'amount'      => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999.99'],
            'refund_date' => [
                'required',
                'date',
                'before_or_equal:today',
                'after_or_equal:' . $payment->payment_date->toDateString(),
            ],
            'reason'      => ['required', 'string', 'max:500'],
        ];
    }
}
