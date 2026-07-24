<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttachParentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'parent_id'  => 'required|exists:parents,id',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',
            'student_id.exists'   => 'Selected student does not exist.',
            'parent_id.required'  => 'Please select a parent.',
            'parent_id.exists'    => 'Selected parent does not exist.',
        ];
    }
}
