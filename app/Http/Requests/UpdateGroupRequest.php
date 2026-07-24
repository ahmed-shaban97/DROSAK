<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',

            'schedule.day' => 'nullable|string',

            'schedule.start_at' => 'nullable',

            'schedule.end_at' => 'nullable|after:schedule.start_at',
        ];
    }
}
