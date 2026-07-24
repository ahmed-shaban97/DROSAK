<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'day'      => 'required|string',
            'start_at' => 'required',
            'end_at'   => 'required|after:start_at',
        ];
    }

    public function messages(): array
    {
        return [
            'day.required'       => 'Day is required.',
            'start_at.required'  => 'Start time is required.',
            'end_at.required'    => 'End time is required.',
            'end_at.after'       => 'End time must be after start time.',
        ];
    }
}
