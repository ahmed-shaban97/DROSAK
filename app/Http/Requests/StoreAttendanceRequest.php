<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attendances' => ['required', 'array'],
            'attendances.*' => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'attendances.required' => 'Attendance data is required.',
            'attendances.array' => 'Attendance data is invalid.',
            'attendances.*.required' => 'Attendance status is required.',
            'attendances.*.in' => 'Attendance status must be Present or Absent.',
        ];
    }
}
