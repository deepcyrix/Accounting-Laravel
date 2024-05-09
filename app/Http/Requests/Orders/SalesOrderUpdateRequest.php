<?php

namespace App\Http\Requests\Orders;

use App\Rules\OrderItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;

class SalesOrderUpdateRequest extends FormRequest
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
            'date' => 'required|date',
            'total_amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'status' => 'required|in:draft,sent',
            'customer_id' => 'required|exists:customers,id',
            'project_id' => 'nullable|exists:projects,id',
            'so_lines' => ['required', new OrderItemJsonRule],
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'date.required' => 'Date is required.',
            'date.date' => 'Date entered invalid format.',
            // 'project_id.required' => 'Project field is required.',
            'project_id.exists' => "Project doesn't exist.",
            'customer_id.required' => 'Customer field is required.',
            'customer_id.exists' => "Customer doesn't exist.",
            'total_amount.required' => 'Total Amount field is required.',
            'total_amount.max' => 'Total Amount field must not exceed hundred trillion digits.',
            'total_amount.regex' => 'Total Amount invalid format. (use XX.XX format)',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
