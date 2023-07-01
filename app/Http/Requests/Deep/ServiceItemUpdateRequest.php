<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class ServiceItemUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'organization_id' => 'required|exists:mysql2.organizations,id',
            'name' => 'required|string',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'kind' => 'required|in:incvat,exvat',
            'vat_type' => 'required|in:VATable,VAT Zero_Rated,VAT Exempt',
            'description' => 'nullable|string',
        ];
    }
}
