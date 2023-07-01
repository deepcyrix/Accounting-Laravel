<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PerspectiveUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255', 'string'],
            'description' => ['nullable', 'max:1000'],
            'categories' => ['required', 'min:1', 'array'],
        ];
    }
}
