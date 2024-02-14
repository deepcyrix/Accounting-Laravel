<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;

class CashReturnStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'cacode' => 'required|alpha_num',
            'type' => 'required|string|in:ca,pca',
            'cash_returned' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'receiver' => 'required|string',
            'returned_date' => 'required|date',
        ];

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'cacode.required' => 'Cash Advance entry is required',
            'cash_returned.regex' => 'Cash return invalid format. (use XX.XX format)',
        ];

        return $messages;
    }
}
