<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankAccountStoreRequest extends FormRequest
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
            'bank_id' => 'required|exists:mysql2.banks,id',
            'account_type_id' => 'required|exists:account_types,id',
            'currency_id' => 'required|exists:mysql2.currencies,id',
            'account_number' => 'required|min:4|max:40|digits_between:10,12',
            'routing_number' => 'nullable|min:4|max:40|digits_between:9,10',
            'label' => 'nullable|min:3|max:20|string',
            'date' => 'nullable|date',
            'balance' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }

    public function messages()
    {
        return [
            'balance.regex' => 'Balance invalid format. (use XX.XX format)',
        ];
    }
}
