<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class BankTransactionStoreRequest extends FormRequest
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
            'date' => ['required', 'date'],
            'desc' => ['required', 'max:255', 'string'],
            'withdrawal' => ['nullable', 'numeric'],
            'deposit' => ['nullable', 'numeric'],
            'vat_output' => ['nullable', 'numeric'],
            'vat_input' => ['nullable', 'numeric'],
            'remarks' => ['nullable', 'max:255', 'string'],
            'source_doc' => ['nullable', 'file'],
            // 'organization_id' => ['required', 'exists:mysql2.organizations,id'],
            'balance' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'bank_account_id' => ['required', 'exists:bank_accounts,id'],
        ];
    }
}
