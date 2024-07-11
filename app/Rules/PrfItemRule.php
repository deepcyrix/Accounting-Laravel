<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;

class PrfItemRule implements ValidationRule
{

    protected $request_type;

    public function __construct($request_type)
    {
        $this->request_type = $request_type;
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
            $data = array_merge($data, ['request_type' => $this->request_type]);
            
            $messages = [
                'expense_item.required_if' => 'Expense Item is required.',
                'expense_item_amt.required_if' => 'Expense Amount is required.',
                'expense_item_amt.regex' => 'Expense Amount invalid format. (use XX.XX format)',
                'expense_item_amt.max' => 'Expense Amount must not exceed hundred trillion digits.',
                'expense_item_file.required_if' => 'Expense file is required, when type of request is Invoice Payment or Reimbursement',
                'expense_item_file.mimes' => 'The file must be a JPG, JPEG, PNG, PDF, DOC, or DOCX file.',
                // 'expense_item_purpose.required_if' => 'Expense Purpose is required.',
                'expense_item_purpose.string' => 'Expense Purpose must be a text.',
            ];
            if(isset($data['particular_id'])){
                //This is for Edit feature
                $validator = Validator::make($data, [
                    'expense_item' => 'required_if:request_type,re,ip|string',
                    'expense_item_amt' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                    // 'expense_item_purpose' => 'required_if:request_type,re,ip|string',
                    'expense_item_purpose' => 'nullable|string',
                ], $messages);
            }
            else{
                $validator = Validator::make($data, [
                    'expense_item' => 'required_if:request_type,re,ip|string',
                    'expense_item_amt' => 'required_if:request_type,re,ip|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                    'expense_item_file' => 'required_if:request_type,re,ip|file|mimes:jpg,jpeg,png,pdf,doc,docx',
                    // 'expense_item_purpose' => 'required_if:request_type,re,ip|string',
                ], $messages);
            }
            $validator->validate();

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Items.');
            }
        }
    }
}
