<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'measurement_c' => ['required', 'numeric', 'min:-999999', 'max:999999'],
            'measurement_t' => ['required', 'numeric', 'min:-999999', 'max:999999'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'measurement_c.required' => 'Measurement Line C is required.',
            'measurement_c.numeric' => 'Measurement Line C must be a valid decimal number.',
            'measurement_t.required' => 'Measurement Line T is required.',
            'measurement_t.numeric' => 'Measurement Line T must be a valid decimal number.',
            'images.*.image' => 'Attached files must be valid images (JPG, PNG, WEBP).',
            'images.*.max' => 'Each image must not exceed 5MB.',
        ];
    }
}
