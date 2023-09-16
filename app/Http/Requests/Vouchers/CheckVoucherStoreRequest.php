<?php

namespace App\Http\Requests\Vouchers;

use Illuminate\Foundation\Http\FormRequest;

class CheckVoucherStoreRequest extends FormRequest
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
            'bank_id' => 'required|exists:mysql2.banks,id',
            'check_num' => 'required|max:25|string',
            'check_date' => 'nullable|date',
            'receiver' => 'nullable|max:255|string',
            'total_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            // 'total_debit' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            // 'total_credit' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'prep' => 'nullable|max:255|string',
            'status' => 'required|in:draft,submitted,reviewedapproved',
            'tax_code_id' => 'nullable|exists:mysql2.tax_codes,id',

            'cv_item_group' => 'required|array|min:1',
            'cv_item_group.*.particular_item' => 'nullable|required|string',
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
            'cv_item_group.*.particular_item.required' => 'All particular item field must be filled',
            'cv_item_group.*.particular_amt.required' => 'All particular amount field must be filled',
            'cv_item_group.*.particular_amt.regex' => 'Particular amount field is invalid. (use $XX.XX format)',

            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}
