<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreParentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'phone'      => ['required', 'string', 'max:20', 'regex:/^[+0-9\s-]{8,20}$/'],
            'password'   => 'required|min:6',
            'student_id' => 'required|exists:students,id',
        ];
    }
}