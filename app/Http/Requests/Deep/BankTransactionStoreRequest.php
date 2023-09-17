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
        $rules = [
            'txntype' => ['required', 'in:withdrawal,deposit'],
            'date' => ['required', 'date'],
            'desc' => ['required', 'max:255', 'string'],
            'withdrawal' => ['nullable', 'required_if:txntype,withdrawal', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'deposit' => ['nullable', 'required_if:txntype,deposit', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_output' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_input' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'remarks' => ['nullable', 'max:255', 'string'],
            'reference' => ['nullable', 'max:255', 'string'],
            'source_doc' => ['array', 'max:5'],
            'source_doc.*' => ['nullable', 'file', 'mimes:jpeg,png,gif,pdf,doc,docx'],
            'balance' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'bank_account_id' => ['required', 'exists:bank_accounts,id'],
        ];
    }

    public function messages()
    {
        $messages = [
            'withdrawal.regex' => 'Withdrawal invalid format. (use XX.XX format)',
            'deposit.regex' => 'Deposit invalid format. (use XX.XX format)',
            'vat_output.regex' => 'Vat output invalid format. (use XX.XX format)',
            'vat_input.regex' => 'Vat input invalid format. (use XX.XX format)',
            'balance.regex' => 'Balance invalid format. (use XX.XX format)',
        ];
    }
}
