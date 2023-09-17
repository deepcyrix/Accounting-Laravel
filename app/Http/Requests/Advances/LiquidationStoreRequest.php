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
            'ca_code' => 'required|numeric',
            'ca_actual_amt' => 'required|numeric',
            'lq_item_group' => 'required|array|min:1',
            'lq_item_group.*.lq_id' => 'nullable|numeric',
            'lq_item_group.*.lq_budget_item' => 'nullable|string',
            'lq_item_group.*.lq_supplier' => 'nullable|string',
            'lq_item_group.*.lq_date' => 'nullable|date',
            'lq_item_group.*.lq_budget_amt' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'lq_item_group.*.lq_actual_amt' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'lq_item_group.*.lq_attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'lq_item_group.*.lq_purpose' => 'nullable|string',
        ];

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'ca_actual_amt.required' => 'Total Actual Amount is required.',
            'lq_item_group.*.lq_attachment.mimes' => 'The file must be a JPG, JPEG, PDF or PNG file.',
            'lq_item_group.*.lq_id.numeric' => 'Liquidation id must be a number',
            'lq_item_group.*.lq_budget_item.string' => 'Liquidation budget item must be a string',
            'lq_item_group.*.lq_supplier.string' => 'Liquidation supplier must be a string',
            'lq_item_group.*.lq_date.date' => 'Liquidation date is not a valid date',
            'lq_item_group.*.lq_budget_amt.regex' => 'Liquidation budget amount invalid format. (use XX.XX format)',
            'lq_item_group.*.lq_actual_amt.regex' => 'Liquidation budget amount invalid format. (use XX.XX format)',
            'lq_item_group.*.lq_purpose.numeric' => 'Liquidation purpose must be a string',
        ];

        return $messages;
    }
}
