<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class InvoiceItemJsonRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     //
    // }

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

        // if (json_last_error() !== JSON_ERROR_NONE) {
        //     return false;
        // }
    
        foreach($datas as $data){
            $validator = Validator::make($data, [
                'item' => 'required',
                'description' => 'required',
                'vat_type' => 'required|in:VATable,VAT Zero_Rated,VAT Exempt',
                'quantity' => 'required'
                // add more validation rules as needed
            ]);
    
            if($validator->fails()){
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
        // return 'The :attribute must be a valid JSON string.';
        return 'Please fill out all the fields in the Items.';
    }
}
