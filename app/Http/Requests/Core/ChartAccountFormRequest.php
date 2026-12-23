<?php

namespace App\Http\Requests\Core;

use App\Models\Core\ChartAccount;
use App\Support\ChartAccountType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChartAccountFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Drop the UI-only `_mode` field; keep `_method` for method override.
        if ($this->has('_mode')) {
            $this->request->remove('_mode');
        }

        // Normalise empty string parent_id to null.
        if ($this->input('parent_id') === '' || $this->input('parent_id') === null) {
            $this->merge(['parent_id' => null]);
        }

        if ($this->has('account_code')) {
            $accountCode = trim((string) $this->input('account_code'));
            $this->merge(['account_code' => $accountCode === '' ? null : $accountCode]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $accountCodeUnique = Rule::unique('chart_accounts', 'account_code')
            ->where(fn ($query) => $query
                ->where('organization_id', auser()->active_organization_id));

        if ($this->route('chart_account')) {
            try {
                $accountCodeUnique->ignore(decrypt($this->route('chart_account')));
            } catch (\Throwable $e) {
                $accountCodeUnique->ignore($this->route('chart_account'));
            }
        }

        return [
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'account_type' => ['nullable', 'string', Rule::in(ChartAccountType::allOptions())],
            'account_code' => ['nullable', 'string', 'max:50', 'regex:/^\d+$/', $accountCodeUnique],
            'parent_id' => [
                $this->isMethod('PATCH') ? 'nullable' : 'required',
                'integer',
                Rule::exists('chart_accounts', 'id')->whereNull('deleted_at'),
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->filled('parent_id')) {
                return;
            }

            $belongsToOrganization = ChartAccount::organizationWide()
                ->whereKey($this->input('parent_id'))
                ->exists();

            if (! $belongsToOrganization) {
                $validator->errors()->add('parent_id', 'The selected parent account does not exist.');
            }
        });
    }

    public function messages()
    {
        return [
            'name.required' => 'The account name is required.',
            'name.string' => 'The account name must be a valid text.',

            'description.string' => 'The description must be a valid text.',
            'account_type.in' => 'Choose a valid account type.',

            'account_code.string' => 'The account code must be a valid text.',
            'account_code.max' => 'The account code must not exceed 50 characters.',
            'account_code.regex' => 'The account code must contain only numbers.',
            'account_code.unique' => 'This account code is already used in this organization.',

            'parent_id.required' => 'Choose a parent account first.',
            'parent_id.integer' => 'The selected parent account does not exist.',
            'parent_id.exists' => 'The selected parent account does not exist.',
        ];
    }
}
