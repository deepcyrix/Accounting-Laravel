<?php

namespace App\Rules\Inflows;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;

class InvoiceItemRule implements ValidationRule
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
                'item_name.required' => 'The Item field is required.',
                'item_name.max' => 'The Item field has reached maximum character.',

                'description.max' => 'The Description field has reached maximum character.',
                'description.required' => 'The Description field is required.',

                'quantity.required' => 'Quantity field is required',
                'quantity.numeric' => 'Quantity field must be numeric',

                'unit_cost.required' => 'Unit Cost field is required.',
                'unit_cost.regex' => 'Unit Cost field invalid format. (use XX.XX format)',
                'unit_cost.max' => 'Unit Cost field must not exceed hundred trillion digits.',

                'subtotal.required' => 'Subtotal is required.',
                'subtotal.regex' => 'Subtotal invalid format. (use XX.XX format)',
                'subtotal.max' => 'Subtotal field must not exceed hundred trillion digits.',

                'vat_type.required' => 'VAT Type is required.',
                'vat_type.in' => 'VAT Type invalid selected type.',

                'item_id.numeric' => 'Invalid item field selected.',

                'percentage.required_if' => 'Select a contract payment term on the item',
            ];

            $validator = Validator::make($data, [
                'item_id' => ['nullable','numeric',],
                'item_name' => ['required','string','max:255'],
                'vat_type' => ['required','string','in:VATable,VAT Zero_Rated,VAT Exempt,NVS'],
                'description' => ['required','string','max:255'],
                'quantity' => ['required','numeric','regex:/^\d+(\.\d{1,2})?$/'],
                'unit_cost' => ['required','numeric','regex:/^\d+(\.\d{1,2})?$/'],
                'subtotal' => ['required','numeric','regex:/^\d+(\.\d{1,2})?$/'],
                'percentage' => ['nullable','required_if:category,progress-billing'],
            ], $messages);

            $validator->validate();

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Items.');
            }
        }
    }
}
