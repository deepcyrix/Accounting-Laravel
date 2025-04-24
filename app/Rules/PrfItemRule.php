<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PrfItemRule implements ValidationRule
{

    protected $request_type;
    protected $status;

    public function __construct($request_type, $status)
    {
        $this->request_type = $request_type;
        $this->status = $status;
    }
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $datas = $value;
        foreach($datas as $data){
            $data = array_merge(
                $data, 
                [
                    'request_type' => $this->request_type,
                    'status' => $this->status
                ]
            );
            
            $messages = [
                'expense_item.required_if' => 'Expense Item is required.',
                'expense_item.max' => 'Expense Item has reached maximum characters.',
                'expense_item_amt.required_if' => 'Expense Amount is required.',
                'expense_item_amt.regex' => 'Expense Amount invalid format. (use XX.XX format)',
                'expense_item_amt.max' => 'Expense Amount must not exceed hundred trillion digits.',
                'expense_item_file.required' => 'Expense file is required, when type of request is Invoice Payment or Reimbursement and status is submitted',
                'expense_item_file.mimes' => 'The file must be a JPG, JPEG, PNG, PDF, DOC, or DOCX file.',
                // 'expense_item_purpose.required_if' => 'Expense Purpose is required.',
                'expense_item_purpose.string' => 'Expense Purpose must be a text.',
            ];
            if(isset($data['particular_id'])){
                //This is for Edit feature
                $validator = Validator::make($data, [
                    'expense_item' => 'required_if:request_type,re,ip|string|max:255',
                    'expense_item_amt' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                    // 'expense_item_purpose' => 'required_if:request_type,re,ip|string',
                    'expense_item_purpose' => 'nullable|string',
                ], $messages);
            }
            else{
                $validator = Validator::make($data, [
                    'expense_item' => 'required_if:request_type,re,ip|string|max:255',
                    'expense_item_amt' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                    'expense_item_file' => [
                        'nullable',
                        Rule::requiredIf(function () use ($data) {
                            return in_array($data['request_type'], ['re', 'ip']) && $data['status'] === 'submitted';
                        }),
                        'file',
                        'mimes:jpg,jpeg,png,pdf,doc,docx',
                    ],
                    // 'expense_item_purpose' => 'required_if:request_type,re,ip|string',
                ], $messages);
            }
            $validator->validate();
            $validator->after(function ($validator) use ($data, $fail) {
                if (
                    in_array($data['request_type'] ?? '', ['re', 'ip']) &&
                    ($data['status'] ?? '') === 'submitted' &&
                    empty($data['expense_item_file'])
                ) {
                    $fail('expense_item_file', 'Expense file is required when type of request is Invoice Payment or Reimbursement and status is submitted.');
                }
            });

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Items.');
            }
        }
    }
}
