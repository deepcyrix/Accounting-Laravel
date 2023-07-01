<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:255', 'string'],
            'platforms' => ['required', 'min:1', 'array'],
            'logo' => ['nullable', 'file'],
            'icon_logo' => ['nullable', 'file'],
            'type' => ['required', 'string', 'in:deep,local,foreign'],
            'status' => ['required', 'string', 'in:onboarding,active,inactive,archived'],
        ];
    }
}
