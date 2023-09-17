<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class TelexVoucherStoreRequest extends FormRequest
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
            'prid' => 'nullable|exists:payment_requests,id',
            'request_date' => 'required|date',
            'payee' => 'required|max:255|string',
            'status' => 'required|in:draft,submitted,reviewed,approved',
            'address' => 'nullable|max:255|string',
            'total_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'receiver' => 'required|max:255|string',
            'tax_code_id' => 'nullable|exists:tax_codes,id',
            'cv_item_group' => 'required|array|min:1',
            'cv_item_group.*.particular_item' => 'required|string',
            'cv_item_group.*.particular_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',

            'sign_title_*' => 'nullable',
            'sign_name_*' => 'required_with:sign_title_*|nullable',
            'sign_position_*' => 'required_with:sign_title_*|nullable',
        ];
    }

    public function messages()
    {
        $messages = [
            'payee.required' => 'Purpose field is required.',
            'total_amt.required' => 'Budget Amount field is required.',
            'approver_id.required_if' => 'Approver field is required when submitting for approval.',
            'received_payment.regex' => 'Received payment format is not valid',
            'receiver.required' => 'Requestor is required.',
            'cv_item_group.*.particular_item.required' => 'All particular item field must be filled',
            'cv_item_group.*.particular_amt.required' => 'All particular amount field must be filled',
            'cv_item_group.*.particular_amt.regex' => 'Particular amount field is invalid. (use XX.XX format)',
            'sign_name_*.required_with' => 'Signatory name missing.',
            'sign_position_*.required_with' => 'Signatory position missing.',
        ];
    }
}
