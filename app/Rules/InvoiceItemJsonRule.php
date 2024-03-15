<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class InvoiceItemJsonRule implements Rule, InvokableRule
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
        if (!is_array($datas) || empty($datas)) {
            $fail('At least 1 item is required');
        }
        foreach ($datas as $data) {
            $validator = Validator::make($data, [
                'item' => 'required',
                'description' => 'required',
                'vat_type' => 'required|in:VATable,VAT Zero_Rated,VAT Exempt',
                'quantity' => 'required',
            ]);

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Invoice Items and ensure that VAT Type is provided with a valid value.');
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
                'item' => 'required',
                'description' => 'required',
                'vat_type' => 'required|in:VATable,VAT Zero_Rated,VAT Exempt',
                'quantity' => 'required',
            ]);

            if ($validator->fails()) {
                dd($validator->getMessageBag(), $datas);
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
        return 'Please fill out all the fields in the Invoice Items and ensure that VAT Type is provided with a valid value.';
    }
}
