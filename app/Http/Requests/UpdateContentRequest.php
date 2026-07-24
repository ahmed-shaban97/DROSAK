<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Lesson,Assignment,Exam'],
            'file_path' => ['required', 'url'],
            'deadline' => ['nullable', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required.',
            'title.max' => 'Title may not be greater than 255 characters.',

            'type.required' => 'Content type is required.',
            'type.in' => 'Invalid content type.',

            'file_path.required' => 'File URL is required.',
            'file_path.url' => 'Please enter a valid URL.',

            'deadline.date' => 'Deadline must be a valid date.',
            'deadline.after' => 'The deadline must be a future date.',
        ];
    }
}
