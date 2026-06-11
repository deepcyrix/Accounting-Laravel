<?php

namespace App\Http\Requests\Banking;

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

    protected function prepareForValidation()
    {
        $this->merge([
            'conversion_rate' => $this->parseMoney($this->input('conversion_rate')),
        ]);
    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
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
            'balance' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'conversion_rate' => 'required_unless:currency_id,111|nullable|numeric',
            'description' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'bank_id.required' => 'Bank is required.',
            'bank_id.exists' => 'Bank does not exists.',
            'account_type_id.required' => 'Account type is required.',
            'account_type_id.exists' => 'Account Type does not exists.',
            'currency_id.required' => 'Currency is required',
            'currency_id.exists' => 'Currency does not exists',
            'account_number.required' => 'Account Number is required',
            'account_number.min' => 'Account number is minimum of 4 entry',
            'account_number.max' => 'Account Number has reach the maximum entry.',
            'routing_number.required' => 'Routing Number is required',
            'routing_number.min' => 'Routing Number is minimum of 4 entry',
            'routing_number.max' => 'Routing Number has reach the maximum entry.',
            'label.min' => 'Label is minimum of 3 entry',
            'balance.regex' => 'Balance invalid format. (use XX.XX format)',
            'balance.max' => 'Balance must not exceed hundred trillion digits.',
            'conversion_rate.required_unless' => 'Exchange rate is required for all currencies except PHP.',
            'conversion_rate.numeric' => 'Exchange rate must be a number.',
            'description.max' => 'Account purpose must not exceed 255 characters.',
            // 'conversion_rate.min' => 'Exchange rate must be greater than zero.',
        ];
    }
}
