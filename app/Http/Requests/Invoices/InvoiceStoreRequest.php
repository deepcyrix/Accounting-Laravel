<?php

namespace App\Http\Requests\Invoices;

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
        $rules = [
            'sales_order_id' => 'nullable|string',
            'inv_date' => 'required|date',
            'due_date' => 'required|date',
            'tax_code_id' => 'nullable|exists:mysql2.tax_codes,id',
            'customer_id' => 'required|exists:customers,id',
            'project_id' => 'nullable|exists:projects,id',
            'private_notes' => 'nullable|min:3|max:3000',
            'public_notes' => 'nullable|min:3|max:3000',
            'invStatus' => 'required|string|in:draft,sent',
            'invLines' => ['required', new InvoiceItemJsonRule],
            'downpayments' => 'nullable|json',
            'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vat' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'total' => 'required|numeric',
            'ewt' => 'nullable|required_with:tax_code_id|numeric',
            'totalDue' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'invDiscount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'discountAmt' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'discountType' => 'nullable|string|in:percent,amount',
            'test' => 'required',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'inv_date.required' => 'Invoice date is required',
            'due_date.required' => 'Invoice due date is required',
            'customer_id.required' => 'Customer is required',
            'invLines.required' => 'Invoice items is required',
            'subtotal.required' => 'Subtotal is required',
            'vat.required' => 'VAT value is required',
            'total.required' => 'Total amount value is required',
            'totalDue.required' => 'Total due amount value is required',

            'subtotal.regex' => 'Subtotal invalid format. (use XX.XX format)',
            //'total.regex' => 'Total invalid format. (use XX.XX format)',
            'vat.regex' => 'Total invalid format. (use XX.XX format)',
            //'totalDue.regex' => 'Total invalid format. (use XX.XX format)',
            //'ewt.regex' => 'Total invalid format. (use XX.XX format)',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
