<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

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
            'status' => 'required|in:draft,submitted',
            'purpose' => 'required|string',
            'requestor' => 'required|string',
            'project' => 'required|string',
            'total_amt_breakdown_inp' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'request_date' => 'required|date',
            'payee' => 'required|string',
            'notes' => 'nullable|string',
            'frequency' => 'required|string|in:onetime,daily,weekly,monthly,quarterly,yearly',
            'approx_date' => 'required_if:frequency,onetime|date',
            'range_date' => 'required_if:frequency,!=onetime|string',
            'pr_item_group.*.budget_item' => 'required|string',
            'pr_item_group.*.budget_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }

    public function messages()
    {
        $messages = [
            'pr_item_group.*.budget_amt.regex' => 'Budget amount invalid format. (use XX.XX format)',
        ];
    }
}
