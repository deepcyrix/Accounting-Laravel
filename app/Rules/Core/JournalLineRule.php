<?php

namespace App\Rules\Core;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;

class JournalLineRule implements ValidationRule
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
            $messages = [
                'account_id.required' => 'An account must be selected for this journal line.',
                'account_id.exists' => 'The account selected does not exists.',

                // 'relate_id.exists' => 'The customer does not exists.',

                'debit.required_if' => 'The debit amount is required when credit is not provided.',
                'debit.regex' => 'The debit amount format is invalid. Use a valid format like 1000.00.',
                'debit.max' => 'The debit amount must not exceed hundred trillion digits.',

                'credit.required_if' => 'The credit amount is required when debit is not provided.',
                'credit.regex' => 'The credit amount format is invalid. Use a valid format like 1000.00.',
                'credit.max' => 'The credit amount must not exceed hundred trillion digits.',
            ];

            $validator = Validator::make($data, [
                'account_id' => 'required|exists:chart_accounts,id', 
                'relate_id' => 'nullable',
                'debit' => 'nullable|required_if:credit,null|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                'credit' => 'nullable|required_if:debit,null|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            ], $messages);

            $validator->after(function ($validator) use ($data) {
                $debit = (float) ($data['debit'] ?? 0);
                $credit = (float) ($data['credit'] ?? 0);

                if ($debit > 0 && $credit > 0) {
                    $validator->errors()->add('credit', 'A journal line cannot have both debit and credit amounts.');
                }
            });

            $validator->validate();

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Items.');
            }
        }
    }
}
