<?php

namespace App\Http\Requests\Deep;

use App\Rules\InvoiceItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;

class InvoiceStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sales_order_id' => 'nullable|string',
            'inv_date' => 'required|date',
            'due_date' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'project_id' => 'nullable|regex:/^[\w-]*$/',
            'private_notes' => 'nullable|min:3|max:1000',
            'public_notes' => 'nullable|min:3|max:1000',
            'invStatus' => 'required|string|in:draft,sent',
            'invLines' => ['required', new InvoiceItemJsonRule],
            'downpayments' => 'nullable|json',
            // 'approver_id' => 'required_if:invStatus,submitted|numeric|exists:users,id',
            'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vat' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'total' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'totalDue' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }

    public function messages(): array
    {
        return [
            'subtotal.regex' => 'Invalid subtotal format, please use $XX.XX format',
            'vat.regex' => 'Invalid vatable format, please use $XX.XX format',
            'total.regex' => 'Invalid vatz format, please use $XX.XX format',
            'totalDue.regex' => 'Invalid vatx format, please use $XX.XX format',
        ];
    }
}
