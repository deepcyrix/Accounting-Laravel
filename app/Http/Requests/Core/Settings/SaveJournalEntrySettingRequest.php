<?php

namespace App\Http\Requests\Core\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveJournalEntrySettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'default_debit_chart_of_account_id' => $this->input('default_debit_chart_of_account_id') ?: null,
            'default_credit_chart_of_account_id' => $this->input('default_credit_chart_of_account_id') ?: null,
        ]);
    }

    public function rules(): array
    {
        $organizationId = auser()->organization->id;

        return [
            'documentType' => ['required', 'string', 'max:255'],
            'default_debit_chart_of_account_id' => [
                'nullable',
                'integer',
                Rule::exists('chart_accounts', 'id')->where('organization_id', $organizationId),
            ],
            'default_credit_chart_of_account_id' => [
                'nullable',
                'integer',
                Rule::exists('chart_accounts', 'id')->where('organization_id', $organizationId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'documentType.required' => 'Document type is required.',
            'documentType.string' => 'Document type must be a valid string.',
            'documentType.max' => 'Document type may not be greater than 255 characters.',
            'default_debit_chart_of_account_id.integer' => 'Default debit account must be a valid chart of account.',
            'default_debit_chart_of_account_id.exists' => 'Selected default debit account is invalid for this organization.',
            'default_credit_chart_of_account_id.integer' => 'Default credit account must be a valid chart of account.',
            'default_credit_chart_of_account_id.exists' => 'Selected default credit account is invalid for this organization.',
        ];
    }

    public function withValidator($validator): void
    {
        // No cross-field validation required for journal entry settings.
    }
}
