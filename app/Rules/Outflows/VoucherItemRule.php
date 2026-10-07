<?php

namespace App\Rules\Outflows;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;

class VoucherItemRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $datas = $value;
        foreach($datas as $data){
            // $data = array_merge(
            //     $data, 
            //     [
            //         'request_type' => $this->request_type,
            //         'status' => $this->status
            //     ]
            // );
            
            $messages = [
                'particular_item.required' => 'Particular Item is required.',
                'particular_item.max' => 'Particular Item has reached maximum characters.',
                'particular_amt.required' => 'Particular Amount is required.',
                'particular_amt.regex' => 'Particular Amount invalid format. (use XX.XX format)',
                'particular_amt.max' => 'Particular Amount must not exceed hundred trillion digits.',
            ];
            if(isset($data['particular_id'])){
                //This is for Edit feature
                $validator = Validator::make($data, [
                    'particular_item' => 'required|string|max:255',
                    'particular_amt' => 'required|regex:/^-?\d+(\.\d{1,2})?$/|max:999999999999999.99',
                ], $messages);
            }
            else{
                $validator = Validator::make($data, [
                    'particular_item' => 'required|string|max:255',
                    'particular_amt' => 'required|regex:/^-?\d+(\.\d{1,2})?$/|max:999999999999999.99',
                ], $messages);
            }
            $validator->validate();

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Items.');
            }
        }
    }
}
