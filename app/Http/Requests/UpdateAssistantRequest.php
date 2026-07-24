<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssistantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $assistant = $this->route('assistant');

        return [
            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email,' . $assistant->user_id,

            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[+0-9\s-]{8,20}$/',
                'unique:users,phone,' . $assistant->user_id,
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Assistant name is required.',
            'name.max' => 'Assistant name may not be greater than 255 characters.',

            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already in use.',

            'phone.regex' => 'Please enter a valid phone number.',
            'phone.unique' => 'This phone number is already in use.',
        ];
    }
}
