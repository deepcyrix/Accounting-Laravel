<?php

namespace App\Http\Requests\Core;

use App\Models\Core\ChartAccount;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChartAccountMoveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct'],
            'parent_id' => ['required', 'integer'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $belongsToOrganization = ChartAccount::organizationWide()
                ->whereKey($this->input('parent_id'))
                ->exists();

            if (! $belongsToOrganization) {
                $validator->errors()->add('parent_id', 'The destination account does not exist.');
            }
        });
    }

    public function messages()
    {
        return [
            'ids.required' => 'Select at least one account to move.',
            'ids.min' => 'Select at least one account to move.',
            'parent_id.required' => 'Choose where the selected accounts should move.',
        ];
    }
}
