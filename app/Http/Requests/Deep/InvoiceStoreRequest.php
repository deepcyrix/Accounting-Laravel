<?php

namespace App\Http\Requests\Deep;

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

            'sign_title_*' => 'nullable',
            'sign_name_*' => 'required_with:sign_title_*|nullable',
            'sign_position_*' => 'required_with:sign_title_*|nullable',
        ];
    }

    public function messages()
    {
        $messages = [
            'subtotal.regex' => 'Subtotal invalid format. (use XX.XX format)',
            'total.regex' => 'Total invalid format. (use XX.XX format)',
            'vat.regex' => 'Total invalid format. (use XX.XX format)',
            'totalDue.regex' => 'Total invalid format. (use XX.XX format)',
            'sign_name_*.required_with' => 'Signatory name missing.',
            'sign_position_*.required_with' => 'Signatory position missing.',
        ];
    }
}
