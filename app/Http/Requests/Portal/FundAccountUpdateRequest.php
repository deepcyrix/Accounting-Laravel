<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class FundAccountUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'custodian_id' => ['required', 'exists:custodians,id'],
            'currency_id' => ['required', 'exists:mysql2.currencies,id'],
            'category' => ['required', 'in:revolving,petty-cash'],
            'purpose' => ['required', 'max:255', 'string'],
            'label' => ['nullable', 'max:255', 'string'],
        ];
    }
}
