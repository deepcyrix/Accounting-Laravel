<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlatformUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255', 'string'],
            'alias' => ['required', 'max:255', 'min:3', 'string'],
            'description' => ['nullable', 'max:255', 'string'],
            'url' => ['required', 'url'],
            'logo' => ['nullable', 'max:255', 'file'],
        ];
    }
}
