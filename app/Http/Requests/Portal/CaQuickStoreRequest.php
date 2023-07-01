<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class CaQuickStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'requestor' => 'required|max:255|string',
            'status' => 'required|in:draft,submitted',
            'budget_amt' => 'required|numeric',
            'purpose' => 'required|max:255|string',
            'request_date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'purpose.required' => 'Purpose field is required.',
            'budget_amt.required' => 'Budget Amount field is required.',
            'requestor.required' => 'Requestor is required.',
        ];
    }
}
