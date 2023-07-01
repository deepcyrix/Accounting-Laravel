<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class CashVoucherStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prid' => 'nullable|exists:payment_requests,id',
            'request_date' => 'required|date',
            'payee' => 'required|max:255|string',
            'status' => 'required|in:draft,submitted,reviewed,approved',
            'address' => 'nullable|max:255|string',
            'total_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'receiver' => 'required|max:255|string',
            'tax_code_id' => 'nullable|exists:tax_codes,id',
            'cv_item_group' => 'required|array|min:1',
            'cv_item_group.*.particular_item' => 'nullable|required|string',
            'cv_item_group.*.particular_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            // 'reviewer_id' => 'nullable|required_if:status,==,submitted|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'payee.required' => 'Purpose field is required.',
            'total_amt.required' => 'Budget Amount field is required.',
            'approver_id.required_if' => 'Approver field is required when submitting for approval.',
            'received_payment.regex' => 'Received payment format is not valid',
            'receiver.required' => 'Requestor is required.',

            'lq_item_group.*.lq_budget_item.required_if' => 'Atleast 1 Budget Item is required.',

            'cv_item_group.*.particular_item.required' => 'Particular item field is required',
            'cv_item_group.*.particular_item.string' => 'Particular item must only be string',
            'cv_item_group.*.particular_amt.required' => 'Cash Voucher Particular Item is required',
            'cv_item_group.*.lq_budget_amt.required_if' => 'Atleast 1 Budget Amount is required if liquidation form added.',
            'cv_item_group.*.particular_amt.regex' => 'Cash Voucher Particular Item is invalid'
        ];
    }
}
