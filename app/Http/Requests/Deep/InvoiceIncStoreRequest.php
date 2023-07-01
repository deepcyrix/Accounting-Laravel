<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceIncStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inv_date' => ['required', 'date'],
            'due_date' => ['required', 'date'],
            'customer_id' => ['required', 'exists:customers,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'ptd' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'invStatus' => ['required', 'string', 'in:draft,submitted'],
            'invLines' => ['required', 'json'],
            // 'approver_id' => 'required_if:invStatus,submitted',
            'subtotal' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vatable' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vatz' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vatx' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'total' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'subtotal.regex' => 'Invalid subtotal format, please use $XX.XX format',
            'vatable.regex' => 'Invalid vatable format, please use $XX.XX format',
            'vatz.regex' => 'Invalid vatz format, please use $XX.XX format',
            'vatx.regex' => 'Invalid vatx format, please use $XX.XX format',
            'total.regex' => 'Invalid total format, please use $XX.XX format',
        ];
    }
}
