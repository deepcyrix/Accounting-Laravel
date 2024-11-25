<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisbursementSettingUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cav_type' => 'nullable|string',
            'chv_type' => 'nullable|string',
            'pcv_type' => 'nullable|string',
            'txv_type' => 'nullable|string',
            'dbv_type' => 'nullable|string',
            'cav_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|min:1',
            'chv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|min:1',
            'pcv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|min:1',
            'txv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|min:1',
            'dbv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|min:1',
        ];
    }

    public function messages()
    {
        return [
            'cav_amount.numeric' => 'Cash Voucher amount must be a numeric.',
            'chv_amount.numeric' => 'Check Voucher amount must be a numeric.',
            'pcv_amount.numeric' => 'Petty Cash Voucher amount must be a numeric.',
            'txv_amount.numeric' => 'Telex Voucher amount must be a numeric.',
            'dbv_amount.numeric' => 'Disbursement Voucher amount must be a numeric.',

            'cav_amount.regex' => 'Cash Voucher amount invalid format. (use XX.XX format).',
            'chv_amount.regex' => 'Check Voucher amount invalid format. (use XX.XX format).',
            'pcv_amount.regex' => 'Petty Cash Voucher amount invalid format. (use XX.XX format).',
            'txv_amount.regex' => 'Telex Voucher amount invalid format. (use XX.XX format).',
            'dbv_amount.regex' => 'Disbursement Voucher invalid format. (use XX.XX format).',

            'cav_amount.min' => 'Cash Voucher amount must be at least 1.00.',
            'chv_amount.min' => 'Check Voucher amount must be at least 1.00.',
            'pcv_amount.min' => 'Petty Cash Voucher must be at least 1.00.',
            'txv_amount.min' => 'Telex Voucher amount must be at least 1.00.',
            'dbv_amount.min' => 'Disbursement Voucher must be at least 1.00.',
        ];
    }
}
