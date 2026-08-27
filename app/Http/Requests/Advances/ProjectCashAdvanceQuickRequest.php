<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectCashAdvanceQuickRequest extends FormRequest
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
            'status' => 'required|in:draft,submitted',
            'budget_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'purpose' => 'required|max:255|string',
            'request_date' => 'required|date',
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
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
