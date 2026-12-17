<?php

namespace App\Http\Requests\Outflows;

use Illuminate\Foundation\Http\FormRequest;

abstract class SliTransactionDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $amountFields = [
            'amount_total_landed_cost',
            'amount_dutiable_value',
            'amount_charges_before_release_from_customs',
            'amount_taxable_imports',
            'amount_exempt_imports',
            'amount_vat',
        ];

        foreach ($amountFields as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $this->merge([$field => str_replace(',', '', trim($value))]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'taxable_month' => ['required', 'date_format:Y-m-d'],
            'sequence_number' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'import_entry_number' => ['required', 'string', 'max:255'],
            'assessment_release_date' => ['required', 'date_format:Y-m-d'],
            'registered_name' => ['required', 'string', 'max:255'],
            'importation_date' => ['required', 'date_format:Y-m-d'],
            'country_of_origin' => ['required', 'string', 'max:255'],
            'amount_total_landed_cost' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999999999.99'],
            'amount_dutiable_value' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999999999.99'],
            'amount_charges_before_release_from_customs' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999999999.99'],
            'amount_taxable_imports' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999999999.99'],
            'amount_exempt_imports' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999999999.99'],
            'amount_vat' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999999999.99'],
            'or_number' => ['required', 'string', 'max:255'],
            'vat_payment_date' => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function messages(): array
    {
        return [
            'taxable_month.date_format' => 'Taxable Month must use the YYYY-MM-DD format.',
            'sequence_number.integer' => 'Sequence # must be a whole number.',
            'sequence_number.max' => 'Sequence # is too large.',
            'assessment_release_date.date_format' => 'Assessment/Release Date must use the YYYY-MM-DD format.',
            'importation_date.date_format' => 'Importation Date must use the YYYY-MM-DD format.',
            'vat_payment_date.date_format' => 'Date of VAT Payment must use the YYYY-MM-DD format.',
            '*.numeric' => 'Amount fields must contain valid numbers.',
            '*.min' => 'Amount fields and Sequence # must not be negative.',
        ];
    }
}
