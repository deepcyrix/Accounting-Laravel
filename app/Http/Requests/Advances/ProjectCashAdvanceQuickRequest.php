<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;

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
            'project_id' => 'required||exists:projects,id',
            'requestor' => 'required|max:255|string',
            'status' => 'required|in:draft,submitted',
            'budget_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'purpose' => 'required|max:255|string',
            'request_date' => 'required|date',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'purpose.required' => 'Purpose field is required.',
            'budget_amt.required' => 'Budget Amount field is required.',
            'budget_amt.regex' => 'Budget Amount invalid format. (use XX.XX format)',
            'requestor.required' => 'Requestor is required.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
