<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssistantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[+0-9\s-]{8,20}$/',
                'unique:users,phone',
            ],

            'password' => 'required|confirmed|min:6',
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

            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 6 characters.',
        ];
    }
}
