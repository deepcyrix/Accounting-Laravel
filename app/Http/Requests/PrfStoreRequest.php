<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'tax_code_id' => 'nullable|exists:mysql2.tax_codes,id',
            'cash_advance_id' => 'required_if:request_type,ca|exists:cash_advances,id',
            'project_cash_advance_id' => 'required_if:request_type,pca|exists:project_cash_advances,id',

            'request_type' => 'required|in:ca,re,pca,ip',
            'mop' => 'required|in:chv,wt,cav,pcv,txv',
            'status' => 'required|in:draft,submitted',

            'purpose' => 'required_if:request_type,re,ip',
            'requestor' => 'required_if:request_type,re,ip',
            'project_id' => 'nullable|exists:projects,id',
            'total_amt_breakdown_inp' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',

            'request_date' => 'required|date',
            'req_payment_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id',
            'pr_item_group' => 'required_if:request_type,re,ip|array|min:1',
            'pr_item_group.*.expense_item' => 'required_if:request_type,re,ip|string',
            'pr_item_group.*.expense_item_amt' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'pr_item_group.*.expense_item_file' => 'required_if:request_type,re,ip|file|mimes:jpg,jpeg,png,pdf,doc,docx',
            'pr_item_group.*.expense_item_purpose' => 'required_if:request_type,re,ip|string',

            'instructions' => 'nullable|string',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'tax_code_id' => 'Tax Code does not exists.',
            'vendor_id.required' => 'Payee is required',
            'vendor_id.exists' => 'Payee does not exists',
            'req_payment_date.required' => 'Request Payment Date is required',
            'req_payment_date.date' => 'Request Payment Date invalid format. (MM/DD/YYYY)',
            'total_amt_breakdown_inp.required_if' => 'Total Amount Breakdown Input is requried',
            'total_amt_breakdown_inp.regex' => 'Total Amount Breakdown Input invalid format. (use XX.XX format)',
            'total_amt_breakdown_inp.max' => 'Total Amount Breakdown Input must not exceed hundred trillion digits.',
            'project_id.required' => 'Project Name is required.',
            'project_id.exists' => 'Project does not exists.',
            'mop.required' => 'Mode of Payment is required.',
            'mop.in' => 'Selected Mode of Payment is invalid.',
            'request_type.in' => 'Selected Request Type is invalid.',
            'cash_advance_id.required_if' => 'Cash Advance Entry is required when payment request type is cash advance.',
            'cash_advance_id.exists' => 'Cash Advance Entry does not exists.',
            'project_cash_advance_id.required_if' => 'Project Cash Advance Entry is required when payment request type is project cash advance.',
            'project_cash_advance_id.exists' => 'Project Cash Advance Entry does not exists.',
            'requestor.required_if' => 'Requested By is required.',
            'purpose.required_if' => 'Purpose is required.',
            'pr_item_group.min' => 'At least 1 Expense item is required',
            'pr_item_group.required_if' => 'At least 1 Expense item is required',
            'pr_item_group.*.expense_item.required_if' => 'Expense Item is required.',
            'pr_item_group.*.expense_item_amt.required_if' => 'Expense Amount is required.',
            'pr_item_group.*.expense_item_amt.regex' => 'Expense Amount invalid format. (use XX.XX format)',
            'pr_item_group.*.expense_item_amt.max' => 'Expense Amount must not exceed hundred trillion digits.',
            'pr_item_group.*.expense_item_file.required_if' => 'Expense file is required, when type of request is Invoice Payment or Reimbursement',
            'pr_item_group.*.expense_item_file.mimes' => 'The file must be a JPG, JPEG, PNG, PDF, DOC, or DOCX file.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
