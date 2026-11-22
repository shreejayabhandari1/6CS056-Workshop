<?php

namespace App\Http\Requests\Course;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'code'           => 'required|string|max:20|unique:courses,code',
            'description'    => 'nullable|string|max:1000',
            'duration_weeks' => 'required|integer|min:1',
            'fee'            => 'required|numeric|min:0',
        ];
    }
}