<?php

namespace App\Http\Requests;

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
            'total_amt_breakdown_inp' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'request_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id|different:id',
            'project_id' => 'required|exists:projects,id|different:id',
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
            'total_amt_breakdown_inp.regex' => 'Budget amount invalid format. (use XX.XX format)',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
