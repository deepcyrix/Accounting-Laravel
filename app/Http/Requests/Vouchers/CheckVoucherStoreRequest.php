<?php

namespace App\Http\Requests\Vouchers;

use App\Models\DisbursementSetting;
use App\Rules\TotalAmountExceedsBalance;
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

    public function prepareForValidation()
    {
        $this->merge([
            'ewt' => $this->parseMoney($this->input('ewt')),
        ]);
    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules($request)
    {
        $voucherType = session('voucherType');
        $maxAmounts = [
            'cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'cav')->first()?->amount,
            'check-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'chv')->first()?->amount,
            'petty-cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'pcv')->first()?->amount,
            'telex-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'txv')->first()?->amount,
            'vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'dbv')->first()?->amount,
        ];
        $maxDisbursementAmt = $maxAmounts[$voucherType] ?? 999999999999999.99;
        // session()->forget('voucherType');
        $rules = [
            'prid' => 'nullable|exists:payment_requests,id',
            'request_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id',
            'bank_id' => 'required|exists:mysql2.banks,id',
            'check_num' => 'required|max:25|string',
            'check_date' => 'nullable|date',
            'receiver' => 'nullable|max:255|string',
            'total_amt' => [
                'required',
                'regex:/^\d+(\.\d{1,2})?$/',
                'lte:' . $maxDisbursementAmt,
                new TotalAmountExceedsBalance($request) // Custom rule added here
            ],
            'ewt' => ['nullable', 'regex:/^\d+(\.\d{1,2})?$/','lte:total_amt'],
            // 'total_debit' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            // 'total_credit' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'prep' => 'nullable|max:255|string',
            'status' => 'required|in:draft,submitted,reviewedapproved',
            'tax_code_id' => 'nullable|exists:mysql2.tax_codes,id',

            'cv_item_group' => 'required|array|min:1',
            'cv_item_group.*.particular_item' => 'nullable|required|string',
            'cv_item_group.*.particular_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $voucherType = session('voucherType');
        $maxAmounts = [
            'cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'cav')->first()?->amount,
            'check-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'chv')->first()?->amount,
            'petty-cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'pcv')->first()?->amount,
            'telex-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'txv')->first()?->amount,
            'vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'dbv')->first()?->amount,
        ];
        $maxDisbursementAmt = format2Dec($maxAmounts[$voucherType]) ?? format2Dec(999999999999999.99);
        // session()->forget('voucherType');
        $messages = [
            'prid.exists' => 'Payment Request does not exists.',
            'request_date.required' => 'Request Date is required.',
            'request_date.date' => 'Request Date invalid format. (MM/DD/YYYY)',
            'vendor_id.required' => 'Payee field is required.',
            'vendor_id.exists' => 'Payee field does not exists.',
            'bank_id.exists' => 'Bank does not exists.',
            'bank_id.required' => 'Bank field is required.',
            'check_num.required' => 'Check Number is required',
            'check_num.max' => 'Check Number has reached maximum character.',
            'check_date' => 'Check Date invalid format. (MM/DD/YYYY)',

            'total_amt.required' => 'Total Amount field is required.',
            'total_amt.regex' => 'Received payment format is not valid',
            'total_amt.max' => 'Received payment must not exceed hundred trillion digits.',
            'total_amt.lte' => "Invalid, total amount must be less than or equal to the maximum disbursement amount: $maxDisbursementAmt",
            'ewt.regex' => 'The EWT format is not valid.',
            'ewt.lte' => 'The EWT amount must not be greater than the total amount.',
            'receiver.required' => 'Receiver is required.',
            'receiver.max' => 'Receiver has reach maximum characters.',
            'tax_code_id.exists' => 'Tax Code does not exists.',

            'cv_item_group.required' => 'At least 1 breakdown item is required.',
            'cv_item_group.min' => 'At least 1 breakdown item is required.',
            'cv_item_group.*.particular_item.required' => 'All particular item field must be filled',
            'cv_item_group.*.particular_amt.required' => 'All particular amount field must be filled',
            'cv_item_group.*.particular_amt.regex' => 'Particular amount field is invalid. (use XX.XX format)',
            'cv_item_group.*.particular_amt.max' => 'Particular amount field must not exceed hundred trillion digits.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
