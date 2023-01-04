<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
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
