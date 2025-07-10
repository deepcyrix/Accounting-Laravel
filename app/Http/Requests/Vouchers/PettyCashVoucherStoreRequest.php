<?php

namespace App\Http\Requests\Vouchers;

use App\Models\DisbursementSetting;
use App\Rules\TotalAmountExceedsBalance;
use Illuminate\Foundation\Http\FormRequest;

class PettyCashVoucherStoreRequest extends FormRequest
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
            // 'payor' => 'required|max:255|string',
            'status' => 'required|in:draft,submitted,reviewed,approved',
            'total_amt' => [
                'required',
                'regex:/^\d+(\.\d{1,2})?$/',
                'lte:' . $maxDisbursementAmt,
                new TotalAmountExceedsBalance($request) // Custom rule added here
            ],
            'ewt' => ['nullable', 'regex:/^\d+(\.\d{1,2})?$/','lte:total_amt'],
            'cv_item_group' => 'required|array|min:1',
            'cv_item_group.*.particular_item' => 'required|string',
            'cv_item_group.*.particular_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            // 'cv_item_group.*.attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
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
            'vendor_id.requried' => 'Payee is required.',
            'vendor_id.exists' => 'Payee does not exists.',
            // 'payor.required' => 'Payor is required',
            // 'payor.max' => 'Payor has reached the maximum character.',
            'total_amt.required' => 'Total Amount is required',
            'total_amt.regex' => 'Total Amount invalid format. (use XX.XX format)',
            'total_amt.max' => 'Total Amount must not exceed hundred trillion digits.',
            'total_amt.lte' => "Invalid, total amount must be less than or equal to the maximum disbursement amount: $maxDisbursementAmt",
            'ewt.regex' => 'The EWT format is not valid.',
            'ewt.lte' => 'The EWT amount must not be greater than the total amount.',

            'cv_item_group.required' => 'At least 1 breakdown item is required.',
            'cv_item_group.min' => 'At least 1 breakdown item is required.',
            'cv_item_group.*.particular_item.required' => 'One of the particular item field is required',
            'cv_item_group.*.particular_item.string' => 'One of the particular item field must be a string',
            'cv_item_group.*.particular_amt.required' => 'One of the particular amount field is required',
            'cv_item_group.*.particular_amt.regex' => 'One of the particular amount field is invalid. (use XX.XX format) ',
            'cv_item_group.*.particular_amt.max' => 'One of the particular amount must not exceed hundred trillion digits.',
            // 'cv_item_group.*.attachment.mimes' => 'One of attachment is not a valid file. (use JPG, JPEG, PNG, PDF, DOC, DOCX, TXT)',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
