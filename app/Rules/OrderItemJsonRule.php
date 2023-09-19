<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class OrderItemJsonRule implements Rule
{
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
                'quantity' => 'required',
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
