<?php

namespace App\Http\Requests\Core;

use App\Rules\Core\JournalLineRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class JournalEntryFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $journalLine = $this->input('journal_lines', []);
        foreach ($journalLine as $index => $item) {
            if (isset($item['debit'])) {
                $journalLine[$index]['debit'] = $this->parseMoney($item['debit']);
            }
            if (isset($item['credit'])) {
                $journalLine[$index]['credit'] = $this->parseMoney($item['credit']);
            }
            if (isset($item['relate_id'])) {
                if ($item['relate_id'] == 'na-selected') {
                    $journalLine[$index]['relate_id'] = null;
                } elseif (str_starts_with((string) $item['relate_id'], 'customer:')) {
                    $journalLine[$index]['customer_id'] = substr((string) $item['relate_id'], strlen('customer:')) ?: null;
                    $journalLine[$index]['vendor_id'] = null;
                    $journalLine[$index]['relate_id'] = $journalLine[$index]['customer_id'];
                } elseif (str_starts_with((string) $item['relate_id'], 'vendor:')) {
                    $journalLine[$index]['vendor_id'] = substr((string) $item['relate_id'], strlen('vendor:')) ?: null;
                    $journalLine[$index]['customer_id'] = null;
                    $journalLine[$index]['relate_id'] = $journalLine[$index]['vendor_id'];
                }
            }
            if (isset($item['customer_id']) && $item['customer_id'] == 'na-selected') {
                $journalLine[$index]['customer_id'] = null;
            }
            if (isset($item['vendor_id']) && $item['vendor_id'] == 'na-selected') {
                $journalLine[$index]['vendor_id'] = null;
            }
        }

        $this->merge([
            'journal_lines' => $journalLine,
            'total_debit' => $this->parseMoney($this->input('total_debit')),
            'total_credit' => $this->parseMoney($this->input('total_credit')),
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'journal_date' => ['required', 'date'],
            'description' => ['required', 'string'],

            'total_debit' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'total_credit' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],

            'project_id' => ['nullable', 'exists:projects,id'],

            'journal_lines' => [
                'required',
                'array',
                'min:2',
                new JournalLineRule,
            ],

            // Optional Fields
            'remarks' => ['nullable', 'string', 'max:255'],
            'tax_date' => ['nullable', 'date'],
            'supporting_document' => ['nullable', 'string'],
            'vat_quarter_filled' => ['nullable', 'in:q1,q2,q3,q4'],
            'itr_quarter' => ['nullable', 'in:q1,q2,q3,q4'],
            'ewt_quarter' => ['nullable', 'in:q1,q2,q3,q4'],

            // Optional Fields Inflows
            'government_number' => ['nullable', 'string'],

            // Optional Fields Outflows
            'vat_category' => ['nullable', 'string'],
            'deductibility' => ['nullable', 'string'],
            'expense_type' => ['nullable', 'string'],
            'receipt_date' => ['nullable', 'date'],
            'si_or_number' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'journal_date.required' => 'The journal date is required.',
            'journal_date.date' => 'Please provide a valid date for the journal entry.',

            'description.required' => 'A description is required for the journal entry.',
            'description.string' => 'The description must be a valid text.',

            'total_debit.required' => 'The total debit amount is required.',
            'total_debit.numeric' => 'The total debit must be a valid number.',
            'total_debit.regex' => 'The total debit must be a valid amount with up to two decimal places.',

            'total_credit.required' => 'The total credit amount is required.',
            'total_credit.numeric' => 'The total credit must be a valid number.',
            'total_credit.regex' => 'The total credit must be a valid amount with up to two decimal places.',

            'project_id.exists' => 'Project does not exists.',

            'journal_lines.required' => 'At least two journal lines are required.',
            'journal_lines.array' => 'The journal lines must be in a valid format.',
            'journal_lines.min' => 'A journal entry must have at least two lines (one debit and one credit).',

            'vat_category.string' => 'The VAT category must be a valid text.',
            'deductibility.string' => 'The deductibility must be a valid text.',
            'tax_date.date' => 'Please provide a valid date for the tax date.',
            'vat_quarter_filled.in' => 'The VAT quarter filled must be one of the following: q1, q2, q3, q4.',
            'itr_quarter.in' => 'The ITR quarter must be one of the following: q1, q2, q3, q4.',
            'ewt_quarter.in' => 'The EWT quarter must be one of the following: q1, q2, q3, q4.',
            'expense_type.string' => 'The expense type must be a valid text.',
            'receipt_date.date' => 'Please provide a valid date for the receipt date.',
            'si_or_number.string' => 'The SI/OR number must be a valid text.',
            'si_or_number.max' => 'The SI/OR number may not be greater than 255 characters.',
            'government_number.string' => 'The government number must be a valid text.',

        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->input('total_debit') != $this->input('total_credit')) {
                $validator->errors()->add('total_credit', 'Total debit and total credit must be equal.');
            }
        });
    }
}
