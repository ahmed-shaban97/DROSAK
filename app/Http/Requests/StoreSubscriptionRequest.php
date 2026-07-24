<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'group_id'   => 'required|exists:groups,id',
            'price'      => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',
            'student_id.exists'   => 'The selected student does not exist.',

            'group_id.required'   => 'Please select a group.',
            'group_id.exists'     => 'The selected group does not exist.',

            'price.required'      => 'Price is required.',
            'price.numeric'       => 'Price must be a number.',
            'price.min'           => 'Price cannot be negative.',

            'start_date.required' => 'Start date is required.',
            'start_date.date'     => 'Start date is invalid.',

            'end_date.required'   => 'End date is required.',
            'end_date.date'       => 'End date is invalid.',
            'end_date.after'      => 'End date must be after the start date.',
        ];
    }
}
