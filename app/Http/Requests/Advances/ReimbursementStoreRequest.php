<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;

class ReimbursementStoreRequest extends FormRequest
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
            'type' => 'string|in:ca,pca',
            'cash_reimbursed' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'reimburser' => 'required|string',
            'reimbursed_date' => 'required|date',
            'attachment' => 'required|file|mimes:docx,doc,txt,jpg,jpeg,png,pdf',
        ];

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'cacode.required' => 'Cash Advance Code is required',
            'cash_reimbursed.regex' => 'Cash reimbursed invalid format. (use XX.XX)',
            'cash_reimbursed.max' => 'Cash reimbursed must not exceed hundred trillion digits.',
            'cash_reimbursed.required' => 'Cash reimbursed is required.',
            'reimburser.required' => 'Reimburse by is required',
            'reimburser.string' => 'Reimburse by must be a text',
            'reimbursed_date.required' => 'Reimburse Date is required',
            'reimbursed_date.date' => 'Reimburse Date invalid format. (MM/DD/YYYY)',
            'attachment.mimes' => 'The file must be a JPG, JPEG, PDF, DOCS or PNG file.',
            'attachment.required' => 'The file is required',
        ];

        return $messages;
    }
}
