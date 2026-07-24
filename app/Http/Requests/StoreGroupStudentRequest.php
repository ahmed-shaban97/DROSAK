<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGroupStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'unique:users,email',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[+0-9\s-]{8,20}$/',
                'unique:users,phone',
            ],

            'password' => [
                'required',
                'min:6',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Student name is required.',

            'email.required' => 'Email is required.',
            'email.email' => 'Enter a valid email.',
            'email.unique' => 'This email already exists.',

            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Invalid phone number.',
            'phone.unique' => 'This phone number already exists.',

            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ];
    }
}
