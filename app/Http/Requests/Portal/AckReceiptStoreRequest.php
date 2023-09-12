<?php

namespace App\Http\Requests\Portal;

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
        return [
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

            'signatories' => 'nullable|array|min:1',
            'signatories.*.sign_title' => 'nullable|string',
            'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
            'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'amount.regex' => 'Amount invalid format. (use $XX.XX format)',
            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}
