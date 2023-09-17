<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class FundTransactionUpdateRequest extends FormRequest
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
        $rules = [
            'txntype' => ['required', 'in:withdrawal,deposit'],
            'date' => ['required', 'date'],
            'desc' => ['required', 'max:255', 'string'],
            'withdrawal' => ['nullable', 'required_if:txntype,withdrawal', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'deposit' => ['nullable', 'required_if:txntype,deposit', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_output' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_input' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'remarks' => ['nullable', 'max:255', 'string'],
            'source_doc' => ['array', 'max:5'],
            'source_doc.*' => ['nullable', 'file'],
            'balance' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'fund_account_id' => ['required', 'exists:fund_accounts,id'],
        ];
    }

    public function messages()
    {
        $messages = [
            'withdrawal.regex' => 'Withdrawal invalid format. (use XX.XX format)',
            'deposit.regex' => 'Deposit invalid format. (use XX.XX format)',
            'vat_output.regex' => 'Withdrawal invalid format. (use XX.XX format)',
            'vat_input.regex' => 'Withdrawal invalid format. (use XX.XX format)',
            'balance.regex' => 'Withdrawal invalid format. (use XX.XX format)',
        ];
    }
}
