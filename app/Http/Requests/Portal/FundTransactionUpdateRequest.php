<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class FundTransactionUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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
}
