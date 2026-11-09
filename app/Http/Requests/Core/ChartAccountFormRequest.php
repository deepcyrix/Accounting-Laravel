<?php

namespace App\Http\Requests\Core;

use App\Models\Core\ChartAccount;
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
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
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
            'name.max' => 'The account name must not exceed 30 characters.',

            'description.string' => 'The description must be a valid text.',

            'parent_id.required' => 'Choose a parent account first.',
            'parent_id.integer' => 'The selected parent account does not exist.',
            'parent_id.exists' => 'The selected parent account does not exist.',
        ];
    }
}
