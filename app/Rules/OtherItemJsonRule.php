<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class OtherItemJsonRule implements InvokableRule, Rule
{
    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure  $fail
     * @return void
     */
    public function __invoke($attribute, $value, $fail)
    {
        $datas = json_decode($value, true);
        if (! is_array($datas) || empty($datas)) {
            $fail('At least 1 item is required.');
        }
        foreach ($datas as $data) {
            $messages = [
                'inflow_item.required' => 'The Item field is required.',
                'inflow_item.max' => 'The Item field has reached maximum character.',
                'expected_amt.required' => 'Expected Amount field is required.',
                'expected_amt.regex' => 'Expected Amount field invalid format. (use XX.XX format)',
                'expected_amt.max' => 'Expected Amount field must not exceed hundred trillion digits.',
            ];
            $validator = Validator::make($data, [
                'inflow_item' => 'required|max:255',
                'expected_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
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
                'inflow_item' => 'required',
                'expected_amt' => 'required',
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
        return 'Please fill out all the fields in the Items.';
    }
}
