<?php

namespace App\Http\Requests\Invoices;

use App\Rules\InvoiceItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;

class InvoiceUpdateRequest extends FormRequest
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
        $rules = [
            'sales_order_id' => 'nullable|string',
            'inv_date' => 'required|date',
            'due_date' => 'required|date',
            'tax_code_id' => 'nullable|exists:mysql2.tax_codes,id|different:id',
            'customer_id' => 'required|exists:customers,id|different:id',
            'project_id' => 'nullable|exists:projects,id|different:id',
            'private_notes' => 'nullable|min:3|max:3000',
            'public_notes' => 'nullable|min:3|max:3000',
            'invStatus' => 'required|string|in:draft,sent',
            'invLines' => ['required', new InvoiceItemJsonRule],
            'downpayments' => 'nullable|json',
            'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vat' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'total' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'ewt' => 'nullable|required_with:tax_code_id|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'totalDue' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'invDiscount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'discountAmt' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'discountType' => 'nullable|string|in:percent,amount',
        ];

        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'subtotal.regex' => 'Subtotal invalid format. (use XX.XX format)',
            'total.regex' => 'Total invalid format. (use XX.XX format)',
            'vat.regex' => 'VAT invalid format. (use XX.XX format)',
            'totalDue.regex' => 'Total Due Less EWT invalid format. (use XX.XX format)',
            'ewt.regex' => 'EWT invalid format. (use XX.XX format)',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
