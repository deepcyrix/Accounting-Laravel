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
            'invStatus' => 'required|string|in:draft,sent,direct',
            'invLines' => ['required', new InvoiceItemJsonRule],
            'downpayments' => 'nullable|json',
            'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'vat' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'total' => 'required|numeric',
            'ewt' => 'nullable|required_with:tax_code_id|numeric',
            'totalDue' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'invDiscount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'discountAmt' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'discountType' => 'nullable|string|in:percent,amount',
        ];

        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'inv_date.required' => 'Invoice date is required',
            'inv_date.date' => 'Invoice date entered invalid format.',
            'due_date.required' => 'Invoice due date is required',
            'due_date.date' => 'Invoice due date entered invalid format.',
            'tax_code_id.exists' => "Tax Code doesn't exists.",
            'customer_id.required' => 'Customer is required',
            'customer_id.exists' => "Customer doesn't exist.",
            // 'project_id.required' => 'Project field is required.',
            'project_id.exists' => "Project doesn't exist.",
            'private_notes.min' => 'Private Notes must be at least :min characters.',
            'private_notes.max' => 'Private Notes must not exceed :max characters.',
            'public_notes.min' => 'Public Notes must be at least :min characters.',
            'public_notes.max' => 'Public Notes must not exceed :max characters.',
            'invLines.required' => 'Invoice items is required',
            'subtotal.required' => 'Subtotal is required',
            'vat.required' => 'VAT value is required',
            'total.required' => 'Total amount value is required',
            'totalDue.required' => 'Total due amount value is required',
            'totalDue.regex' => 'Total due amount invalid format. (use XX.XX format)',
            'totalDue.max' => 'Total due amount must not exceed hundred trillion digits.',

            'subtotal.regex' => 'Subtotal invalid format. (use XX.XX format)',
            'subtotal.max' => 'Subtotal amount must not exceed hundred trillion digits.',
            'total.regex' => 'Total invalid format. (use XX.XX format)',
            'total.max' => 'Total amount must not exceed hundred trillion digits.',
            'vat.regex' => 'Total invalid format. (use XX.XX format)',
            'vat.max' => 'VAT amount must not exceed hundred trillion digits.',

            'invDiscount.numeric' => 'Invoice Discount amount should be numeric.',
            'invDiscount.regex' => 'Invoice Discount amount invalid. (use XX.XX format)',
            'invDiscount.max' => 'Invoice Discount amount must not exceed hundred trillion digits.',
            'discountAmt.numeric' => 'Discount amount should be numeric.',
            'discountAmt.regex' => 'Discount amount invalid. (use XX.XX format)',
            'discountAmt.max' => 'Discount amount must not exceed hundred trillion digits.',
            'discountType.string' => 'Discount type should be text.',
            'discountType.in' => 'Invalid discount type selected.',
            'ewt.required_with' => 'Less: Withholding Tax is required.',
            'ewt.regex' => 'Less: Withholding Tax invalid format. (use XX.XX format)',
            'ewt.max' => 'Less: Withholding Tax amount must not exceed hundred trillion digits.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
