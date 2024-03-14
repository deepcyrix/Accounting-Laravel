<?php

namespace App\Http\Requests;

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
            'amount' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:15',
            'bank_id' => 'nullable|exists:mysql2.banks,id',
            'branch' => 'nullable|max:255|string',
            'reference' => 'nullable|max:255|string',
            'terms' => 'nullable|required_if:purpose,null|max:2000|string',
            'purpose' => 'nullable|required_if:terms,null|max:2000|string',
            'receiver' => 'required|max:255|string',
            'receiver_position' => 'nullable|max:255|string',
            'received_date' => 'required|date',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'received_from.required' => 'Received from field is required',
            'received_from.max' => 'Received from field must not exceed :max characters.',
            'received_from.string' => 'Received from field invalid format',
            'amount.required' => 'Amount is required.',
            'amount.regex' => 'Amount invalid format. (use XX.XX format)',
            'amount.max' => 'Amount must not exceed :max digits.',
            'bank_id.exists' => 'Bank does not exists.',
            'branch.max' => 'Branch field must not exceed :max characters',
            'branch.string' => 'Branch field invalid format',
            'reference.max' => 'Reference field must not exceed :max characters',
            'reference.string' => 'Reference field invalid format',
            'terms.max' => 'Terms field must not exceed :max characters',
            'terms.required_if' => 'Terms is required',
            'purpose.max' => 'Purpose field must not exceed :max characters',
            'purpose.required_if' => 'Purpose is required',
            'receiver.required' => 'Receiver is required',
            'receiver.max' => 'Receiver must not exceed :max characters',
            'receiver.string' => 'Receiver invalid format',
            'receiver_position.max' => 'Receiver Position must not exceed :max characters',
            'receiver_position.string' => 'Receiver Position invalid format',
            'received_date.required' => 'Received Date is required',
            'received_date.date' => 'Received Date invalid format.',
            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
