<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class AckReceiptStoreRequest extends FormRequest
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
            'received_from' => 'required|max:255|string',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'bank_id' => 'nullable|exists:mysql2.banks,id',
            'branch' => 'nullable|max:255|string',
            'reference' => 'nullable|max:255|string',
            'terms' => 'nullable|required_if:purpose,null|max:2000|string',
            'purpose' => 'nullable|required_if:terms,null|max:2000|string',
            'receiver' => 'required|max:255|string',
            'receiver_position' => 'nullable|max:255|string',
            'received_date' => 'required|date',
            'sign_title_*' => 'nullable',
            'sign_name_*' => 'required_with:sign_title_*|nullable',
            'sign_position_*' => 'required_with:sign_title_*|nullable',
        ];
    }

    public function messages()
    {
        $messages = [
            'amount.regex' => 'Amount invalid format. (use XX.XX format)',
            'sign_name_*.required_with' => 'Signatory name missing.',
            'sign_position_*.required_with' => 'Signatory position missing.',
        ];
    }
}
