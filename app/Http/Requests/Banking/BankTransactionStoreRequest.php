<?php

namespace App\Http\Requests\Banking;

use App\Rules\Banking\ValidTransactionDateRule;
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

    protected function prepareForValidation()
    {
        $this->merge([
            'deposit' => $this->parseMoney($this->input('deposit')),
            'withdrawal' => $this->parseMoney($this->input('withdrawal')),
            'balance' => $this->parseMoney($this->input('balance')),
            'vat_output' => $this->parseMoney($this->input('vat_output')),
            'vat_input' => $this->parseMoney($this->input('vat_input')),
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
            'txntype' => ['required', 'in:withdrawal,deposit'],
            'transaction_date' => [
                'required', 
                'date',
                new ValidTransactionDateRule('bank_transactions','date', 'Invalid date entered.', request()->bank_account_id, request()->transaction_date)
            ],
            'description' => ['required', 'max:255', 'string'],
            'withdrawal' => ['nullable', 'required_if:txntype,withdrawal', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'max:999999999999999.99'],
            'deposit' => ['nullable', 'required_if:txntype,deposit', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'max:999999999999999.99'],
            // 'vat_output' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'max:999999999999999.99'],
            // 'vat_input' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'max:999999999999999.99'],
            'remarks' => ['nullable', 'string', 'max:65535'],
            'reference' => ['nullable', 'max:255', 'string'],
            'conversion_rate' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'max:999999999999999.99'],
            // 'source_doc' => ['array', 'max:5'],
            // 'source_doc.*' => ['nullable', 'file', 'mimes:jpeg,png,gif,pdf,doc,docx'],
            // 'source_doc' => ['nullable', 'file', 'mimes:png,jpg,jpeg,gif,pdf,doc,docx'],
            'balance' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'max:999999999999999.99'],
            'bank_account_id' => ['required', 'exists:bank_accounts,id'],
            'statement_date' => ['nullable', 'date'],
            'statement_description' => ['nullable', 'string', 'max:255'],
            // 'source_doc' => ['nullable', 'file', 'mimes:png,jpg,jpeg,gif,pdf,doc,docx'],
            'source_doc' => [
                'nullable',
                // 'required_without:document_link',
                'file',
                'max:10240', // 10 MB
                'mimes:png,jpg,jpeg,gif,pdf,doc,docx',
            ],
            'document_link' => [
                'nullable',
                // 'required_without:source_doc',
                'url',
            ],
            'statement_reference' => ['nullable', 'string', 'max:255'],
            'statement_remarks' => ['nullable', 'string', 'max:255']
        ];
    }

    public function messages()
    {
        return [
            'txntype.required' => 'Transaction type is required.',
            'txntype.in' => 'Transaction type must be either withdrawal or deposit.',
            'description.required' => 'Description is required.',
            'description.max' => 'Description has reach the maximum characters.',
            'withdrawal.required_if' => 'Withdrawal field is required',
            'withdrawal.regex' => 'Withdrawal invalid format. (use XX.XX format)',
            'withdrawal.max' => 'Withdrawal must not exceed hundred trillion digits.',
            'deposit.regex' => 'Deposit invalid format. (use XX.XX format)',
            'deposit.max' => 'Deposit must not exceed hundred trillion digits.',
            'deposit.required_if' => 'Deposit field is required',
            // 'vat_output.regex' => 'Vat output invalid format. (use XX.XX format)',
            // 'vat_output.max' => 'Vat outpu must not exceed hundred trillion digits.',
            // 'vat_input.regex' => 'Vat input invalid format. (use XX.XX format)',
            // 'vat_input.max' => 'Vat input must not exceed hundred trillion digits.',
            'conversion_rate.regex' => 'Exchange Rate invalid format. (use XX.XX format)',
            'conversion_rate.numeric' => 'Exchange Rate must be a number',
            'balance.regex' => 'Balance invalid format. (use XX.XX format)',
            'balance.max' => 'Balance must not exceed hundred trillion digits.',
            'remarks.max' => 'Remarks has reach the maximum characters.',
            'bank_account_id.required' => 'Bank account is required.',
            'bank_account_id.exists' => 'Bank account does not exists.',
            
            'source_doc.file' => 'Source Document invalid file uploaded',
            'source_doc.mimes' => 'Source Document has an invalid file format. Accepted formats are: png, jpg, jpeg, gif, pdf, doc, docx.',
            'source_doc.required_without' => 'You must either upload a contract file or provide a document link.',
            'source_doc.max' => 'The contract file may not be greater than 10MB.',

            'document_link.required_without' => 'You must either provide a document link or upload a contract file.',
            'document_link.url' => 'The document link must be a valid URL.',
            
            'statement_date.required_with' => 'Statement Date is required when a source document is provided.',
            'statement_description.required_with' => 'Description is required when a source document is provided.',
            'statement_reference.max' => 'Reference must not exceed 255 characters.',
            'statement_remarks.max' => 'Remarks must not exceed 255 characters.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->filled('source_doc') || $this->filled('document_link')) {
                if (! $this->filled('statement_date')) {
                    $validator->errors()->add('statement_date', 'The statement date is required when a document or link is provided.');
                }

                if (! $this->filled('statement_description')) {
                    $validator->errors()->add('statement_description', 'The description is required when a document or link is provided.');
                }
            }
        });
    }

}
