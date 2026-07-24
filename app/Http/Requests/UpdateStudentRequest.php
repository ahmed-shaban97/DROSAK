<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|max:20|regex:/^[+0-9\s-]{8,20}$/',
            'groups'   => 'required|array|min:1',
            'groups.*' => 'exists:groups,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Student name is required.',
            'phone.required'     => 'Phone number is required.',
            'phone.regex'        => 'Enter a valid phone number.',
            'groups.required'    => 'Please select at least one group.',
            'groups.array'       => 'Invalid groups data.',
            'groups.min'         => 'Please select at least one group.',
            'groups.*.exists'    => 'One of the selected groups does not exist.',
        ];
    }
}
