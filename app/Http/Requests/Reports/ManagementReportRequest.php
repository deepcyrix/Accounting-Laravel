<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ManagementReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'start_date' => $this->input('start_date') ?: now()->startOfYear()->toDateString(),
            'end_date' => $this->input('end_date') ?: now()->toDateString(),
        ]);
    }

    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'categories' => ['sometimes', 'array'],
            'categories.*' => [
                'string',
                Rule::exists('categories', 'code')
                    ->where('organization_id', auser()->organization->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.date_format' => 'The start date must use the YYYY-MM-DD format.',
            'end_date.date_format' => 'The end date must use the YYYY-MM-DD format.',
            'end_date.after_or_equal' => 'The end date must be on or after the start date.',
            'categories.array' => 'The categories filter must be a list of categories.',
            'categories.*.exists' => 'One or more selected categories are invalid.',
        ];
    }
}
