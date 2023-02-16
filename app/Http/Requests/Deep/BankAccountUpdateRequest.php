<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class BankAccountUpdateRequest extends FormRequest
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
            'organization_id' => 'required|exists:mysql2.organizations,id',
            'bank_id' => 'required|exists:mysql2.banks,id',
            'account_type_id' => 'required|exists:account_types,id',
            'currency_id' => 'required|exists:mysql2.currencies,id',
            'account_num' => 'required|min:4|max:255',
            'label' => 'nullable|min:4|max:255|string',
            'beginning_balance' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }
}
