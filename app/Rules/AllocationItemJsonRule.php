<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class AllocationItemJsonRule implements Rule,InvokableRule
{
    public function __invoke($attribute, $value, $fail)
    {
        $datas = json_decode($value, true);
        if (!is_array($datas) || empty($datas)) {
            $fail('At least 1 item is required');
        }

        foreach ($datas as $data) {
            $messages = [
                'budget_item.required' => 'The Expense item field is required.',
                'budget_amt.required' => 'The Expense amount field is required.',
            ];
            $validator = Validator::make($data, [
                'budget_item' => 'required',
                'budget_amt' => 'required',
            ],$messages);

            
            
            $validator->validate();

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Items.');
            }
        }
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        //
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The validation error message.';
    }
}
