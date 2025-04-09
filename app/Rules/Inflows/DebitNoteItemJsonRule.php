<?php

namespace App\Rules\Inflows;

use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class DebitNoteItemJsonRule implements InvokableRule, Rule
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
            $fail('At least 1 item is required');
        }
        foreach ($datas as $data) {
            // $data = array_merge($data, ['category' => $this->category]);
            $messages = [
                // 'item.required' => 'The Item field is required.',
                'item.max' => 'The Item field has reached maximum character.',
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
                'item_id.numeric' => 'Invalid item field selected.',
            ];
            $validator = Validator::make($data, [
                'item' => 'nullable|max:255|string',
                'description' => 'required|string|max:255',
                'quantity' => 'required|numeric|min:1',
                'unit_cost' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99|min:1',
                'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                'item_id' => 'nullable|numeric',
            ], $messages);

            $validator->validate();

            if ($validator->fails()) {
                $fail('Please fill out all the fields in the Item breakdowns.');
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
                'item' => 'required|max:255|string',
                'description' => 'required|string|max:255',
                'quantity' => 'required|numeric|min:1',
                'unit_cost' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99|min:1',
                'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                'item_id' => 'nullable|numeric',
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
        return 'Please fill out all the fields in the Item breakdowns.';
    }
}
