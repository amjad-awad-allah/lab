<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCubeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $cubeId = $this->route('cube')?->id ?? $this->route('cube');

        return [
            'serial_number' => ['required', 'string', 'max:255', Rule::unique('cubes', 'serial_number')->ignore($cubeId)],
            'lot_number' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
        ];
    }
}
