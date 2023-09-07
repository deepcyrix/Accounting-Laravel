<?php

namespace App\Http\Requests\Portal;

use App\Rules\InvoiceItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;

class InvoiceStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'sales_order_id' => 'nullable|string',
            'inv_date' => 'required|date',
            'due_date' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'project_id' => 'nullable|regex:/^[\w-]*$/',
            'private_notes' => 'nullable|min:3|max:3000',
            'public_notes' => 'nullable|min:3|max:3000',
            'invStatus' => 'required|string|in:draft,sent',
            'invLines' => ['required', new InvoiceItemJsonRule],
            'downpayments' => 'nullable|json',

            'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vat' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'total' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'totalDue' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',

            'signatories' => 'nullable|array|min:1',
            'signatories.*.sign_title' => 'nullable|string',
            'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
            'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'subtotal.regex' => 'Subtotal invalid format. (use $XX.XX format)',
            'total.regex' => 'Total invalid format. (use $XX.XX format)',
            'vat.regex' => 'Total invalid format. (use $XX.XX format)',
            'totalDue.regex' => 'Total invalid format. (use $XX.XX format)',
            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}
