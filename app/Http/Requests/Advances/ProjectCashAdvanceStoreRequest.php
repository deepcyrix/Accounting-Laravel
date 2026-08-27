<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectCashAdvanceStoreRequest extends FormRequest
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
            'organization_branch_id' => [
                'nullable',
                Rule::exists('mysql2.organization_branches', 'id')
                    ->where('organization_id', auser()->active_organization_id),
            ],
            'code_optional' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9 _\-()]+$/'],
            'project_id' => 'required||exists:projects,id',
            'requestor' => 'required|max:255|string',
            'payment_request_id' => 'nullable|exists:payment_requests,id',
            'status' => 'required|in:draft,submitted',
            'budget_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'purpose' => 'required|max:255|string',
            'request_date' => 'nullable|date',
            'liquidation_flag' => 'boolean',
            'lq_item_group' => 'nullable|required_if:liquidation_flag,==,1|array|min:1',
            'lq_item_group.*.lq_budget_amt' => 'nullable|required_if:liquidation_flag,==,1|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'lq_item_group.*.lq_budget_item' => 'nullable|required_if:liquidation_flag,==,1|string',
            'lq_item_group.*.lq_purpose' => 'nullable|required_if:liquidation_flag,==,1|string',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'code_optional.max' => 'Reference code must not exceed 30 characters.',
            'code_optional.regex' => 'Reference code may only contain letters, numbers, spaces, underscores, dashes, and parentheses.',
            'project_id.required' => 'Project field is required.',
            'project_id.exists' => "Project doesn't exist.",
            'purpose.required' => 'Purpose field is required.',
            'purpose.max' => 'Purpose has reached maximum characters.',
            'purpose.string' => 'Purpose field must be string.',
            'budget_amt.required' => 'Budget Amount field is required.',
            'budget_amt.regex' => 'Budget Amount invalid format. (use XX.XX format)',
            'budget_amt.max' => 'Budget Amount must not exceed hundred trillion digits.',
            'requestor.required' => 'Requestor is required.',
            'requestor.max' => 'Requestor has reached maximum characters.',
            'requestor.string' => 'Requestor must be string.',
            'request_date.required' => 'Request Date is requried.',
            'request_date.date' => 'Request Date invalid format. (MM/DD/YYYY)',
            'lq_item_group.required_if' => 'At least 1 item breakdown is required',
            'lq_item_group.*.lq_budget_amt.required_if' => 'At least 1 Budget Amount is required if liquidation form added.',
            'lq_item_group.*.lq_budget_item.required_if' => 'At least 1 Budget Item is required.',
            'lq_item_group.*.lq_purpose.required_if' => 'At least 1 Budget Item Purpose is required.',
            'lq_item_group.*.lq_budget_amt.regex' => 'Balance invalid format. (use XX.XX format)',
            'lq_item_group.*.lq_budget_amt.max' => 'Balance must not exceed hundred trillion digits.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
