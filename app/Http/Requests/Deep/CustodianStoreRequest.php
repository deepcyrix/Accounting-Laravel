<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class CustodianStoreRequest extends FormRequest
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
            'email' => ['required', 'unique:custodians,email', 'email'],
            'contact_num' => ['nullable', 'unique:custodians,contact_num', 'max:255', 'string'],
        ];
    }
}
