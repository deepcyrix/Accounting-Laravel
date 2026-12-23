<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FinancialReportGenerateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $now = now();

        $this->merge([
            'period' => $this->input('period', 'yearly'),
            'year' => $this->input('year', $now->year),
            'quarter' => $this->input('quarter', $now->quarter),
            'month' => $this->input('month', $now->month),
            'compare_periods' => $this->input('compare_periods', 1),
            'coa_level' => $this->input('coa_level', 2),
            'report' => $this->input('report', 'balance-sheet'),
        ]);
    }

    public function rules(): array
    {
        return [
            'period' => ['required', Rule::in(['yearly', 'quarterly', 'monthly'])],
            'year' => ['required', 'integer', 'between:1900,2100'],
            'quarter' => ['required', 'integer', 'between:1,4'],
            'month' => ['required', 'integer', 'between:1,12'],
            'compare_periods' => ['required', 'integer', 'between:1,5'],
            'coa_level' => ['required', 'integer', 'min:1'],
            'report' => ['required', Rule::in([
                'balance-sheet',
                'income-statement',
                'statement-of-cash-flows',
                'statement-of-changes-in-equity',
            ])],
            'generate' => ['sometimes', Rule::in(['1', 1, true])],
        ];
    }
}
