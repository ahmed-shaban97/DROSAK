<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttachStudentToGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

public function rules(): array
{
    return [
        'student_id' => ['required', 'exists:students,id'],
        'group_ids' => ['required', 'array', 'min:1'],
        'group_ids.*' => ['exists:groups,id'],
    ];
}
public function messages(): array
{
    return [
        'student_id.required' => 'Please select a student.',
        'student_id.exists'   => 'The selected student is invalid.',
        'group_ids.required'  => 'Please select at least one group.',
        'group_ids.min'       => 'Please select at least one group.',
        'group_ids.*.exists'  => 'One of the selected groups is invalid.',
    ];
}
}
