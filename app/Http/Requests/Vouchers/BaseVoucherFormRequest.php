<?php

namespace App\Http\Requests\Vouchers;

use App\Models\DisbursementSetting;
use App\Rules\Outflows\VoucherItemRule;
use App\Rules\TotalAmountExceedsBalance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BaseVoucherFormRequest extends FormRequest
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
        $cvItemGroup = $this->input('cv_item_group', []);
        foreach ($cvItemGroup as $index => $item) {
            if (isset($item["particular_amt"])) {
                $cvItemGroup[$index]["particular_amt"] = $this->parseMoney($item["particular_amt"]);
            }
            if (($item['tax_code_id'] ?? null) === '') {
                $cvItemGroup[$index]['tax_code_id'] = null;
            }
        }

        $this->merge([
            'cv_item_group' => $cvItemGroup,
            'ewt' => $this->parseMoney($this->input('ewt')),
            'subtotal_amount' => $this->parseMoney($this->input('subtotal_amount')),
            'vat_sales' => $this->parseMoney($this->input('vat_sales')),
            'vat_zero_rated' => $this->parseMoney($this->input('vat_zero_rated')),
            'vat_exempt' => $this->parseMoney($this->input('vat_exempt')),
            'non_vat' => $this->parseMoney($this->input('non_vat')),
            'subtotal_sales' => $this->parseMoney($this->input('subtotal_sales')),
            'vat' => $this->parseMoney($this->input('vat')),
            'less_adjustment' => $this->parseMoney($this->input('less_adjustment')),
            'total_lewt' => $this->parseMoney($this->input('total_lewt')),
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
    public function rules()
    {
        $voucherType = $this->voucherType ?? 'vouchers';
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


        // Dynamically resolve the singular route binding name
        $voucherRouteKey = str_replace('-', '_', \Illuminate\Support\Str::singular($voucherType));

        // Will be either model or ID depending on route binding
        $voucherFromRoute = $this->route($voucherRouteKey);

        switch ($voucherType) {
            case 'cash-vouchers':
                $additional_rules = [
                    'receiver' => 'required|max:255|string',
                    'received_from' => 'nullable|max:255|string',
                ];
                break;
            case 'check-vouchers':
                $additional_rules = [
                    'receiver' => 'nullable|required_if:status,submitted|max:255|string',
                    'received_from' => 'nullable|max:255|string',
                    'bank_id' => 'nullable|required_if:status,submitted|exists:mysql2.banks,id',
                    'check_num' => 'nullable|required_if:status,submitted|max:25|string',
                    'check_date' => 'nullable|required_if:status,submitted|date',
                    'prep' => 'nullable|max:255|string',
                ];
                break;
            case 'petty-cash-vouchers':
                $additional_rules = [
                    'payment_releaser' => 'required|string|max:255',
                    'payment_approver' => 'required|string|max:255',
                    'payment_receiver' => 'required|string|max:255',

                    'released_payment_by' => [
                        'nullable',
                        'string',
                        function ($attribute, $value, $fail) {
                            if ($value !== 'custom' && !is_null($value) && !is_numeric(deobfuscate($value))) {
                                $fail("The selected releaser is invalid.");
                            }
                        },
                    ],
                    'approved_payment_by' => [
                        'nullable',
                        'string',
                        function ($attribute, $value, $fail) {
                            if ($value !== 'custom' && !is_null($value) && !is_numeric(deobfuscate($value))) {
                                $fail("The selected approver is invalid.");
                            }
                        },
                    ],
                    'received_payment_by' => [
                        'nullable',
                        'string',
                        function ($attribute, $value, $fail) {
                            if ($value !== 'custom' && !is_null($value) && !is_numeric(deobfuscate($value))) {
                                $fail("The selected receiver is invalid.");
                            }
                        },
                    ],
                ];
                break;
            case 'telex-vouchers':
                $additional_rules = [
                    'receiver' => 'required|max:255|string',
                    'received_from' => 'nullable|max:255|string',
                ];
                break;
            case 'vouchers':
                $additional_rules = [
                    'receiver' => 'required|max:255|string',
                    'received_from' => 'nullable|max:255|string',
                ];
                break;
            default:
                $additional_rules = [];
                break;
        }

        $totalLewtRules = ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'];
        if ($this->input('tax_code_id') !== null) {
            $totalLewtRules[] = 'gt:0';
        }

        $rules = [
            'organization_branch_id' => [
                'nullable',
                Rule::exists('mysql2.organization_branches', 'id')
                    ->where('organization_id', auser()->active_organization_id),
            ],
            'code_optional' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9 _\-()]+$/'],
            'prid' => 'nullable|exists:payment_requests,id',
            'request_date' => 'required|date',
            'invoice_date' => 'nullable|date',
            'vendor_id' => 'required|exists:vendors,id',
            'status' => 'required|in:draft,submitted,reviewed,approved',
            'address' => 'nullable|max:255|string',
            'total_amt' => [
                'required',
                'regex:/^\d+(\.\d{1,2})?$/',
                'lte:' . $maxDisbursementAmt,
                new TotalAmountExceedsBalance($this, $voucherFromRoute) // Custom rule added here
            ],
            'ewt' => ['nullable', 'regex:/^\d+(\.\d{1,2})?$/','lte:total_amt'],
            'remarks' => ['nullable', 'string'],
            'tax_code_id' => [
                'nullable',
                'exists:mysql2.tax_codes,id',
                    // Restriction for Voucher to have the same ATC code as PRF
                    // function ($attribute, $value, $fail) {
                    //     $prid = $this->input('prid');
                        
                    //     if ($prid) {
                    //         $paymentRequest = \App\Models\Outflows\PaymentRequest::find($prid);
                    //         if ($paymentRequest && $paymentRequest->tax_code_id != $value) {
                    //             $fail("The selected ATC does not match the Payment Request’s ATC.");
                    //         }
                    //     }
                    // },
            ],
            'total_lewt' => $totalLewtRules,

            'cv_item_group' => [
                'required',
                'array',
                'min:1',
                new VoucherItemRule()
            ],
            'cv_item_group.*.tax_code_id' => ['nullable', 'integer', 'exists:mysql2.tax_codes,id'],

            // VAT Breakdown
            'subtotal_amount' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'gt:0'],
            'vat_sales' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_zero_rated' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_exempt' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'non_vat' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'subtotal_sales' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'less_adjustment' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
        ];
        $rules = array_merge($rules, $additional_rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $voucherType = $this->voucherType ?? 'vouchers';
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

        switch ($voucherType) {
            case 'cash-vouchers':
                $additional_rules = [
                    'receiver.required' => 'Receiver is required.',
                    'receiver.max' => 'Receiver has reach maximum characters.',

                    'received_from.max' => 'Recevied From has reach maximum characters.',
                ];
                break;
            case 'check-vouchers':
                $additional_rules = [
                    'receiver.required_if' => 'Receiver is required before setting to For Approval.',
                    'receiver.max' => 'Receiver has reach maximum characters.',

                    'received_from.max' => 'Recevied From has reach maximum characters.',

                    'bank_id.exists' => 'Bank does not exists.',
                    'bank_id.required_if' => 'Bank field is required before setting to For Approval.',
                    'check_num.required_if' => 'Check Number is required before setting to For Approval.',
                    'check_num.max' => 'Check Number has reached maximum character.',
                    'check_date.required_if' => 'Check Date is required before setting to For Approval.',
                    'check_date' => 'Check Date invalid format. (MM/DD/YYYY)',
                ];
                break;
            case 'petty-cash-vouchers':
                $additional_rules = [
                    // --- APPROVER ---
                    'approved_payment_by.required' => 'Please select the approver under "Approved For Payment By."',
                    'approved_payment_by.string' => 'The approver selection must be a valid option.',
                    'payment_approver.required' => 'Please enter the name under "Approved For Payment By."',
                    'payment_approver.string' => 'The entered approver name must be a valid text.',

                    // --- RELEASER ---
                    'released_payment_by.required' => 'Please select the custodian under "Released Payment By."',
                    'released_payment_by.string' => 'The custodian selection must be a valid option.',
                    'payment_releaser.required' => 'Please enter the name under "Released Payment By."',
                    'payment_releaser.string' => 'The entered custodian name must be a valid text.',

                    // --- RECEIVER ---
                    'received_payment_by.required' => 'Please select the receiver under "Received Payment By."',
                    'received_payment_by.string' => 'The receiver selection must be a valid option.',
                    'payment_receiver.required' => 'Please enter the name under "Received Payment By."',
                    'payment_receiver.string' => 'The entered receiver name must be a valid text.',

                    // --- CUSTOM inline closure fallback messages ---
                    'released_payment_by.invalid' => 'The selected custodian is invalid.',
                    'approved_payment_by.invalid' => 'The selected approver is invalid.',
                    'received_payment_by.invalid' => 'The selected receiver is invalid.',
                ];
                break;
            case 'telex-vouchers':
                $additional_rules = [
                    'receiver.required' => 'Receiver is required.',
                    'receiver.max' => 'Receiver has reach maximum characters.',

                    'received_from.max' => 'Recevied From has reach maximum characters.',
                ];
                break;
            case 'vouchers':
                $additional_rules = [
                    'receiver.required' => 'Receiver is required.',
                    'receiver.max' => 'Receiver has reach maximum characters.',

                    'received_from.max' => 'Recevied From has reach maximum characters.',
                ];
                break;
            default:
                $additional_rules = [];
                break;
        }

        $messages = [
            'code_optional.max' => 'Reference code must not exceed 30 characters.',
            'code_optional.regex' => 'Reference code may only contain letters, numbers, spaces, underscores, dashes, and parentheses.',
            'prid.exists' => 'Payment Request does not exists.',
            'request_date.required' => 'Request Date is required.',
            'request_date.date' => 'Request Date invalid format. (MM/DD/YYYY)',
            'vendor_id.required' => 'Payee field is required.',
            'vendor_id.exists' => 'Payee field does not exists.',
            'address.required' => 'Address is required.',
            'address.max' => 'Address has reach maximum characters.',
            'total_amt.required' => 'Total Amount field is required.',
            'total_amt.regex' => 'Received payment format is not valid',
            'total_amt.max' => 'Received payment must not exceed hundred trillion digits.',
            'total_amt.lte' => "Invalid, total amount must be less than or equal to the maximum disbursement amount: $maxDisbursementAmt",
            'ewt.regex' => 'The EWT format is not valid.',
            'ewt.lte' => 'The EWT amount must not be greater than the total amount.',
            'tax_code_id.exists' => 'Tax Code does not exists.',

            'subtotal_amount.required' => 'The subtotal amount is required.',
            'subtotal_amount.numeric' => 'The subtotal amount must be a valid number.',
            'subtotal_amount.regex' => 'The subtotal amount must be a valid monetary value (up to 2 decimal places).',
            'subtotal_amount.gt' => 'Subtotal amount must be greater than 0.',

            'vat_sales.numeric' => 'The VAT sales must be a valid number.',
            'vat_sales.regex' => 'The VAT sales must be a valid monetary value (up to 2 decimal places).',

            'vat_zero_rated.numeric' => 'The VAT zero-rated amount must be a valid number.',
            'vat_zero_rated.regex' => 'The VAT zero-rated amount must be a valid monetary value (up to 2 decimal places).',

            'vat_exempt.numeric' => 'The VAT exempt amount must be a valid number.',
            'vat_exempt.regex' => 'The VAT exempt amount must be a valid monetary value (up to 2 decimal places).',

            'non_vat.numeric' => 'The non-VAT amount must be a valid number.',
            'non_vat.regex' => 'The non-VAT amount must be a valid monetary value (up to 2 decimal places).',

            'subtotal_sales.required' => 'The subtotal sales amount is required.',
            'subtotal_sales.numeric' => 'The subtotal sales amount must be a valid number.',
            'subtotal_sales.regex' => 'The subtotal sales amount must be a valid monetary value (up to 2 decimal places).',

            'vat.numeric' => 'The VAT amount must be a valid number.',
            'vat.regex' => 'The VAT amount must be a valid monetary value (up to 2 decimal places).',

            'total_lewt.numeric' => 'The total amount due for withholding tax agent must be a valid number.',
            'total_lewt.regex' => 'The total amount due for withholding tax agent must be a valid monetary value (up to 2 decimal places).',
            'total_lewt.gt' => 'The total amount due for withholding tax agent must be greater than 0.',
            'less_adjustment.numeric' => 'The less adjustment amount must be a valid number.',
            'less_adjustment.regex' => 'The less adjustment amount must be a valid monetary value (up to 2 decimal places).',
        ];
        $messages = array_merge($messages, $additional_rules, getSignatoryRules());

        return $messages;
    }
}
