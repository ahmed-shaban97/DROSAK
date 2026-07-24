<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'price'      => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'status'     => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'price.required'      => 'Price is required.',
            'price.numeric'       => 'Price must be a number.',
            'price.min'           => 'Price cannot be negative.',

            'start_date.required' => 'Start date is required.',
            'start_date.date'     => 'Start date is invalid.',

            'end_date.required'   => 'End date is required.',
            'end_date.date'       => 'End date is invalid.',
            'end_date.after'      => 'End date must be after the start date.',

            'status.required'     => 'Status is required.',
            'status.in'           => 'Invalid subscription status.',
        ];
    }
}
