<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;

class LiquidationStoreRequest extends FormRequest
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
            'ca_code' => 'required|alpha_num',
            'ca_actual_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            // 'ca_budget_amt' => ['required', 'numeric', function ($attribute, $value, $fail) {
            //     if ($value > request()->checker_budget) {
            //         $fail('The total budget amount exceeded the budget amount.');
            //     } elseif ($value < request()->checker_budget) {
            //         $fail('The total budget amount less than the budget amount.');
            //     }
            // }],
            'ca_budget_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'lq_item_group' => 'required|array|min:1',
            'lq_item_group.*.lq_id' => 'nullable|numeric',
            'lq_item_group.*.lq_budget_item' => 'required|string',
            'lq_item_group.*.lq_supplier' => 'required|string',
            'lq_item_group.*.lq_date' => 'required|date',
            'lq_item_group.*.lq_budget_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'lq_item_group.*.lq_actual_amt' => 'nullable|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'lq_item_group.*.lq_attachment' => 'required|file|mimes:docx,doc,txt,jpg,jpeg,png,pdf',
            'lq_item_group.*.lq_purpose' => 'required|string',
        ];

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'ca_code.required' => 'Cash Advance Code is required',
            'ca_actual_amt.required' => 'Total Actual Amount is required.',
            'ca_actual_amt.regex' => 'Total Actual Amount invalid format. (use XX.XX format)',
            'ca_actual_amt.max' => 'Total Actual Amount must not exceed hundred trillion digits.',
            'ca_budget_amt.required' => 'Total Budget Amount is required.',
            'ca_budget_amt.regex' => 'Total Budget Amount invalid format. (use XX.XX format)',
            'ca_budget_amt.max' => 'Total Budget Amount must not exceed hundred trillion digits.',
            'lq_item_group.required' => 'At least 1 Liquidation Item is required',
            'lq_item_group.min' => 'At least 1 Liquidation Item is required',
            'lq_item_group.*.lq_attachment.mimes' => 'The file must be a JPG, JPEG, PDF or PNG file.',
            'lq_item_group.*.lq_attachment.required' => 'The file is required',
            'lq_item_group.*.lq_id.numeric' => 'Liquidation id must be a number',
            'lq_item_group.*.lq_budget_item.required' => 'Liquidation budget item is required',
            'lq_item_group.*.lq_budget_item.string' => 'Liquidation budget item must be a string',
            'lq_item_group.*.lq_supplier.string' => 'Liquidation supplier must be a string',
            'lq_item_group.*.lq_supplier.required' => 'Liquidation supplier is required',
            'lq_item_group.*.lq_date.date' => 'Liquidation date is not a valid date',
            'lq_item_group.*.lq_date.required' => 'Liquidation date is required',
            'lq_item_group.*.lq_budget_amt.regex' => 'Liquidation budget amount invalid format. (use XX.XX format)',
            'lq_item_group.*.lq_budget_amt.max' => 'Liquidation budget amount must not exceed hundred trillion digits.',
            'lq_item_group.*.lq_budget_amt.required' => 'Liquidation budget amount is required',
            'lq_item_group.*.lq_actual_amt.regex' => 'Liquidation actual amount invalid format. (use XX.XX format)',
            'lq_item_group.*.lq_actual_amt.max' => 'Liquidation actual amount must not exceed hundred trillion digits.',
            'lq_item_group.*.lq_actual_amt.required' => 'Liquidation actual amount is required',
            'lq_item_group.*.lq_purpose.string' => 'Liquidation purpose must be a string',
            'lq_item_group.*.lq_purpose.required' => 'Liquidation purpose is required',
        ];

        return $messages;
    }
}
