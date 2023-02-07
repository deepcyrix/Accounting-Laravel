<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class AllocationStoreRequest extends FormRequest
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
        return [
            'status' => 'required|in:draft,submitted',
            'purpose' => 'required_if:request_type,re,ip',
            'requestor' => 'required_if:request_type,re,ip',
            'project' => 'required_if:request_type,re,ip,ca',
            'total_amt_breakdown_inp' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'request_date' => 'required|date',
            'payee' => 'required|string',
            'notes' => 'nullable|string',

            'pr_item_group.*.budget_item' => 'required_if:request_type,re,ip|string',
            'pr_item_group.*.budget_amt' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }
}
