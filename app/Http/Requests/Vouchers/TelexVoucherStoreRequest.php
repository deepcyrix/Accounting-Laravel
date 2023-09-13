<?php

namespace App\Http\Requests\Vouchers;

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
        return [
            'prid' => 'nullable|exists:payment_requests,id',
            'request_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id',
            'status' => 'required|in:draft,submitted,reviewed,approved',
            'address' => 'nullable|max:255|string',
            'total_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'receiver' => 'required|max:255|string',
            'tax_code_id' => 'nullable|exists:tax_codes,id',
            'cv_item_group' => 'required|array|min:1',
            'cv_item_group.*.particular_item' => 'required|string',
            'cv_item_group.*.particular_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',

            'signatories' => 'nullable|array|min:1',
            'signatories.*.sign_title' => 'nullable|string',
            'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
            'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'vendor_id.required' => 'Payee field is required.',
            'total_amt.required' => 'Total Amount field is required.',
            'approver_id.required_if' => 'Approver field is required when submitting for approval.',
            'total_amt.regex' => 'Received payment format is not valid',
            'receiver.required' => 'Receiver is required.',
            'cv_item_group.*.particular_item.required' => 'All particular item field must be filled',
            'cv_item_group.*.particular_amt.required' => 'All particular amount field must be filled',
            'cv_item_group.*.particular_amt.regex' => 'Particular amount field is invalid. (use $XX.XX format)',
            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}

