<?php

namespace App\Http\Requests\PaymentRequest;

use App\Rules\PrfItemRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class PrfStoreRequest extends FormRequest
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
        $prItemGroup = $this->input('pr_item_group', []);
        foreach ($prItemGroup as $index => $item) {
            if (isset($item["expense_item_amt"])) {
                $prItemGroup[$index]["expense_item_amt"] = $this->parseMoney($item["expense_item_amt"]);
            }
        }
        $this->merge([
            'pr_item_group' => $prItemGroup,
            'ewt' => $this->parseMoney($this->input('ewt')),
            'total_amt_lewt' => $this->parseMoney($this->input('total_amt_lewt')),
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
        $rules = [
            'organization_branch_id' => [
                'nullable',
                Rule::exists('mysql2.organization_branches', 'id')
                    ->where('organization_id', auser()->active_organization_id),
            ],
            'code_optional' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9 _\-()]+$/'],
            'tax_code_id' => 'nullable|required_if:with_form,yes|exists:mysql2.tax_codes,id',
            'cash_advance_id' => 'required_if:request_type,ca|exists:cash_advances,id',
            'project_cash_advance_id' => 'required_if:request_type,pca|exists:project_cash_advances,id',

            'request_type' => 'required|in:ca,re,pca,ip,dr,tp',
            'mop' => 'required|in:chv,wt,cav,pcv,txv',
            'status' => 'required|in:draft,submitted',

            'purpose' => 'nullable|required_if:request_type,re,ip,dr,tp|string',
            'requestor' => 'required_if:request_type,re,ip,dr,tp|max:255',
            'project_id' => 'required_if:request_type,re,ip,dr,pca,tp|exists:projects,id',
            'total_amt_breakdown_inp' => 'required_if:request_type,re,ip,dr,tp|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',

            'request_date' => 'required|date',
            'req_payment_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id',
            'pr_item_group' => [
                'required_if:request_type,re,ip,dr,tp',
                'array',
                // 'min:1', 
                new PrfItemRule($this->request_type, $this->status)
            ],

            'instructions' => 'nullable|string',
            'ewt' => 'nullable|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'total_amt_lewt' => 'nullable|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            // 'ewt_year' => ['nullable', 'digits:4', 'integer', 'min:1900', 'max:' . date('Y')],
            // 'ewt_quarter' => ['nullable', 'in:Q1,Q2,Q3,Q4'],
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'code_optional.max' => 'Reference code must not exceed 30 characters.',
            'code_optional.regex' => 'Reference code may only contain letters, numbers, spaces, underscores, dashes, and parentheses.',
            'tax_code_id.required_if' => 'ATC is required if with BIR form 2307.',
            'tax_code_id.exists' => 'Tax Code does not exists.',
            'vendor_id.required' => 'Payee is required',
            'vendor_id.exists' => 'Payee does not exists',
            'req_payment_date.required' => 'Request Payment Date is required',
            'req_payment_date.date' => 'Request Payment Date invalid format. (MM/DD/YYYY)',
            'total_amt_breakdown_inp.required_if' => 'Total Amount Breakdown Input is requried',
            'total_amt_breakdown_inp.regex' => 'Total Amount Breakdown Input invalid format. (use XX.XX format)',
            'total_amt_breakdown_inp.max' => 'Total Amount Breakdown Input must not exceed hundred trillion digits.',
            'project_id.required_if' => 'Project Name is required.',
            'project_id.exists' => 'Project does not exists.',
            'mop.required' => 'Mode of Payment is required.',
            'mop.in' => 'Selected Mode of Payment is invalid.',
            'request_type.in' => 'Selected Request Type is invalid.',
            'cash_advance_id.required_if' => 'Cash Advance Entry is required when payment request type is cash advance.',
            'cash_advance_id.exists' => 'Cash Advance Entry does not exists.',
            'project_cash_advance_id.required_if' => 'Project Cash Advance Entry is required when payment request type is project cash advance.',
            'project_cash_advance_id.exists' => 'Project Cash Advance Entry does not exists.',
            'requestor.required_if' => 'Requested By is required.',
            'requestor.max' => 'Requestor field must not exceed :max characters.',
            'requestor.string' => 'Requestor must be a valid text value.',

            'purpose.required_if' => 'Purpose is required.',
            'purpose.max' => 'Purpose field must not exceed :max characters.',
            'purpose.string' => 'Purpose must be a valid text value.',

            // 'pr_item_group.min' => 'At least 1 Expense item is required',
            'pr_item_group.required_if' => 'At least 1 Expense item is required',
            
            'total_amt_lewt.regex' => 'Total amount less Withheld invalid format. (use XX.XX format)',
            'total_amt_lewt.max' => 'Total amount less Withheld must not exceed hundred trillion digits',

            'ewt.regex' => 'Total Withheld invalid format. (use XX.XX format)',
            'ewt.max' => 'Total Withheld must not exceed hundred trillion digits.',
            
            // 'ewt_year.digits' => 'The year must be a 4-digit number.',
            // 'ewt_year.integer' => 'The year must be an integer.',
            // 'ewt_year.min' => 'The year must not be earlier than 1900.',
            // 'ewt_year.max' => 'The year cannot be in the future.',
            // 'ewt_quarter.in' => 'The quarter must be one of Q1, Q2, Q3, or Q4.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
