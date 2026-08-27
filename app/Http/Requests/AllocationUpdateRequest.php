<?php

namespace App\Http\Requests;

use App\Rules\AllocationItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AllocationUpdateRequest extends FormRequest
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
            'status' => 'required|in:draft,active',
            'purpose' => 'required|string|max:255',
            'requestor' => 'required|string|max:255',
            'so_lines' => ['required', 'json', new AllocationItemJsonRule],
            'total_amt_breakdown_inp' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'request_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id|different:id',
            'project_id' => 'nullable|exists:projects,id|different:id',
            'notes' => 'nullable|string',
            'frequency' => 'required|string|in:onetime,daily,weekly,monthly,quarterly,yearly',
            'approx_date' => 'required_if:frequency,onetime|date',
            'range_date' => 'required_if:frequency,!=onetime|string',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            // 'project_id.required' => 'Project is required.',
            'project_id.exists' => 'Project does not exists.',
            'vendor_id.required' => 'Payee is required.',
            'vendor_id.exists' => 'Payee does not exists.',
            'purpose.required' => 'Purpose is required',
            'purpose.max' => 'Purpose has reached maximum characters.',
            'requestor.required' => 'Requestor is required',
            'requestore.max' => 'Requestor has reached maximum characters.',
            'frequency.in' => 'Frequency is invalid.',
            'approx_date.required_if' => 'Approximate Date is required',
            'approx_date.date' => 'Approximate Date invalid format. (MM/DD/YYYY)',
            'total_amt_breakdown_inp.required' => 'Total amount breakdown is required.',
            'total_amt_breakdown_inp.regex' => 'Total amount breakdown invalid format. (use XX.XX format)',
            'total_amt_breakdown_inp.max' => 'Amount must not exceed hundred trillion digits.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
