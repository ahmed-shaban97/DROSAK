<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'scores' => ['required', 'array', 'min:1'],
            'scores.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'scores.required' => 'Please enter at least one grade.',
            'scores.array' => 'Invalid grades format.',
            'scores.min' => 'Please enter at least one grade.',

            'scores.*.numeric' => 'Grade must be a number.',
            'scores.*.min' => 'Grade cannot be less than 0.',
            'scores.*.max' => 'Grade cannot be greater than 100.',
        ];
    }
}
