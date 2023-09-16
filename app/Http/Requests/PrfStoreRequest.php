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
        return [
            'tax_code_id' => 'nullable|exists:mysql2.tax_codes,id',
            'cash_advance_id' => 'required_if:request_type,ca|exists:cash_advances,id',
            'project_cash_advance_id' => 'required_if:request_type,pca|exists:project_cash_advances,id',

            'request_type' => 'required|in:ca,re,pca,ip',
            'mop' => 'required|in:chv,wt,cav,pcv,txv',
            'status' => 'required|in:draft,submitted',

            'purpose' => 'required_if:request_type,re,ip',
            'requestor' => 'required_if:request_type,re,ip',
            'project' => 'required_if:request_type,re,ip,ca',
            'total_amt_breakdown_inp' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/',

            'request_date' => 'required|date',
            'req_payment_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id',
            'pr_item_group' => 'required_if:request_type,re,ip|array|min:1',
            'pr_item_group.*.expense_item' => 'required_if:request_type,re,ip|string',
            'pr_item_group.*.expense_item_amt' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/',
            'pr_item_group.*.expense_item_file' => 'required_if:request_type,re,ip|file|mimes:jpg,jpeg,png,pdf,doc,docx',

            'instructions' => 'nullable|string',
            'approved_by' => 'nullable|string',

            'signatories' => 'nullable|array|min:1',
            'signatories.*.sign_title' => 'nullable|string',
            'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
            'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'project.required' => 'Project Name is required.',
            'mop.required' => 'Mode of Payment is required.',
            'mop.in' => 'Selected Mode of Payment is invalid.',
            'request_type.in' => 'Selected Request Type is invalid.',
            'cash_advance_id.required_if' => 'Cash Advance Entry is required when payment request type is cash advance.',
            'project_cash_advance_id.required_if' => 'Project Cash Advance Entry is required when payment request type is project cash advance.',
            'requestor.required' => 'Requested By is required.',
            'pr_item_group.*.expense_item.required' => 'Expense Item is required.',
            'pr_item_group.*.expense_item_amt.required' => 'Expense Amount is required.',
            'pr_item_group.*.expense_item_amt.regex' => 'Expense Amount invalid format. (use $XX.XX format)',
            'pr_item_group.*.expense_item_file.required_if' => 'Expense file is required, when type of request is Invoice Payment or Reimbursement',
            'pr_item_group.*.expense_item_file.mimes' => 'The file must be a JPG, JPEG, PNG, PDF, DOC, or DOCX file.',

            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}
