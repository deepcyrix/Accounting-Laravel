<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class ProjectAdvanceStoreRequest extends FormRequest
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
            'project' => 'required|max:255|string',
            'requestor' => 'required|max:255|string',
            'payment_request_id' => 'nullable|exists:payment_requests,id',
            'status' => 'required|in:draft,submitted',
            'budget_amt' => 'required|numeric',
            // 'actual_amt' => 'nullable|numeric',
            'purpose' => 'required|max:255|string',
            'request_date' => 'nullable|date',
            // 'approved_date' => 'nullable|date',
            // 'approver_id' => 'nullable|required_if:status,==,submitted|exists:users,id',
            'liquidation_flag' => 'boolean',
            'lq_item_group' => 'nullable|required_if:liquidation_flag,==,1|array|min:1',
            'lq_item_group.*.lq_budget_amt' => 'nullable|required_if:liquidation_flag,==,1|regex:/^\d+(\.\d{1,2})?$/',
            'lq_item_group.*.lq_budget_item' => 'nullable|required_if:liquidation_flag,==,1|string',
            'lq_item_group.*.lq_purpose' => 'nullable|required_if:liquidation_flag,==,1|string',
            'sign_title_*' => 'nullable',
            'sign_name_*' => 'required_with:sign_title_*|nullable',
            'sign_position_*' => 'required_with:sign_title_*|nullable',
        ];
    }

    public function messages()
    {
        $messages = [
            'purpose.required' => 'Purpose field is required.',
            'budget_amt.required' => 'Budget Amount field is required.',
            'approver_id.required_if' => 'Approver field is required when submitting for approval.',
            'requestor.required' => 'Requestor is required.',
            'lq_item_group.*.lq_budget_amt.required_if' => 'Atleast 1 Budget Amount is required if liquidation form added.',
            'lq_item_group.*.lq_budget_amt.regex' => 'Budget amount invalid format. (use XX.XX format)',
            'lq_item_group.*.lq_budget_item.required_if' => 'Atleast 1 Budget Item is required.',
            'lq_item_group.*.lq_purpose.required_if' => 'Atleast 1 Budget Item Purpose is required.',
            'sign_name_*.required_with' => 'Signatory name missing.',
            'sign_position_*.required_with' => 'Signatory position missing.',
        ];
    }
}
