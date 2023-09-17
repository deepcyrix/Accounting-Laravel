<?php

namespace App\Http\Requests\Deep;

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
        $rules = [
            'prid' => 'nullable|exists:payment_requests,id',
            'request_date' => 'required|date',
            'payee' => 'required|max:255|string',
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
            // 'reviewer_id' => 'nullable|required_if:status,==,submitted|exists:users,id',
            // 'ca_item_group' => 'nullable|array',
            // 'ca_item_group.*.debit' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            // 'ca_item_group.*.credit' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'sign_title_*' => 'nullable',
            'sign_name_*' => 'required_with:sign_title_*|nullable',
            'sign_position_*' => 'required_with:sign_title_*|nullable',
        ];
    }

    public function messages()
    {
        $messages = [
            'cv_item_group.*.particular_amt.regex' => 'Particular amount invalid format. (use XX.XX format)',
            'sign_name_*.required_with' => 'Signatory name missing.',
            'sign_position_*.required_with' => 'Signatory position missing.',
        ];
    }
}
