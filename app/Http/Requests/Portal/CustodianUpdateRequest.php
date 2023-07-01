<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustodianUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('custodians', 'email')->ignore($this->custodian)],
            'contact_num' =>  ['nullable', 'max:255', 'string', Rule::unique('custodians', 'contact_num')->ignore($this->custodian)],
        ];
    }
}
