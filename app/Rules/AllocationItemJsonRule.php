<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class AllocationItemJsonRule implements InvokableRule, Rule
{
    public function __invoke($attribute, $value, $fail)
    {
        $datas = json_decode($value, true);
        if (! is_array($datas) || empty($datas)) {
            $fail('At least 1 item is required');
        }

        foreach ($datas as $data) {
            $messages = [
                'budget_item.required' => 'The Expense item field is required.',
                'budget_item.max' => 'The Expense item field has reached maximum character.',
                'budget_amt.required' => 'The Expense amount field is required.',
                'budget_amt.regex' => 'Expected Amount field invalid format. (use XX.XX format)',
                'budget_amt.max' => 'Expected Amount field must not exceed hundred trillion digits.',
            ];
            $validator = Validator::make($data, [
                'budget_item' => 'required|max:255',
                'budget_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            ], $messages);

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
        $datas = json_decode($value, true);

        foreach ($datas as $data) {
            $validator = Validator::make($data, [
                'budget_item' => 'required|max:255',
                'budget_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            ]);

            if ($validator->fails()) {
                return false;
            }
        }

        return true;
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
