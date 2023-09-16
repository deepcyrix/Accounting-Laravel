<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;

class ProjectCashAdvanceStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'project' => 'required|max:255|string',
            'requestor' => 'required|max:255|string',
            'payment_request_id' => 'nullable|exists:payment_requests,id',
            'status' => 'required|in:draft,submitted',
            'budget_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'purpose' => 'required|max:255|string',
            'request_date' => 'nullable|date',
            'liquidation_flag' => 'boolean',
            'lq_item_group' => 'nullable|required_if:liquidation_flag,==,1|array|min:1',
            'lq_item_group.*.lq_budget_amt' => 'nullable|required_if:liquidation_flag,==,1|regex:/^\d+(\.\d{1,2})?$/',
            'lq_item_group.*.lq_budget_item' => 'nullable|required_if:liquidation_flag,==,1|string',
            'lq_item_group.*.lq_purpose' => 'nullable|required_if:liquidation_flag,==,1|string',

            'signatories' => 'nullable|array|min:1',
            'signatories.*.sign_title' => 'nullable|string',
            'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
            'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'purpose.required' => 'Purpose field is required.',
            'budget_amt.required' => 'Budget Amount field is required.',
            'budget_amt.regex' => 'Budget Amount invalid format. (use $XX.XX format)',
            'requestor.required' => 'Requestor is required.',
            'lq_item_group.*.lq_budget_amt.required_if' => 'Atleast 1 Budget Amount is required if liquidation form added.',
            'lq_item_group.*.lq_budget_amt.regex' => 'Budget amount invalid format. (use $XX.XX format)',
            'lq_item_group.*.lq_budget_item.required_if' => 'Atleast 1 Budget Item is required.',
            'lq_item_group.*.lq_purpose.required_if' => 'Atleast 1 Budget Item Purpose is required.',

            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}
