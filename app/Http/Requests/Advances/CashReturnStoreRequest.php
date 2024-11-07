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
            'cash_returned' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'receiver' => 'required|string',
            'returned_date' => 'required|date',
            'attachment' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
        ];

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'cacode.required' => 'Cash Advance entry is required',
            'cash_returned.required' => 'Cash return is required',
            'cash_returned.regex' => 'Cash return invalid format. (use XX.XX format)',
            'cash_returned.max' => 'Cash Return must not exceed hundred trillion digits.',
            'receiver.required' => 'Receiver is required.',
            'receiver.string' => 'Receiver must be string.',
            'returned_date.required' => 'Return Date is required',
            'returned_date.date' => 'Return Date invalid format. (MM/DD/YYYY)',
            'attachment.mimes' => 'The file must be a JPG, JPEG, PDF, DOCS or PNG file.',
            'attachment.required' => 'The file is required',
        ];

        return $messages;
    }
}
