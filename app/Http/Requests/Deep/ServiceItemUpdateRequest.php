<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class ServiceItemUpdateRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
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

    public function messages()
    {
        return [
            'amount.regex' => 'Amount invalid format. (use $XX.XX format)'
        ];
    }
}
