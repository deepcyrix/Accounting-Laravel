<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class PcvStoreRequest extends FormRequest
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
            'prid' => 'nullable|exists:payment_requests,id',
            'request_date' => 'required|date',
            'payee' => 'required|max:255|string',
            'payor' => 'required|max:255|string',
            'status' => 'required|in:draft,submitted,reviewed,approved',
            'total_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'cv_item_group' => 'required|array|min:1',
            'cv_item_group.*.particular_item' => 'required|string',
            'cv_item_group.*.particular_amt' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'cv_item_group.*.attachment' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx,txt',
            'sign_title_*' => 'nullable',
            'sign_name_*' => 'required_with:sign_title_*|nullable',
            'sign_position_*' => 'required_with:sign_title_*|nullable',
        ];
    }

    public function messages()
    {
        $messages = [
            'cv_item_group.*.particular_item.required' => 'One of the particular item field is required',
            'cv_item_group.*.particular_item.string' => 'One of the particular item field must be a string',
            'cv_item_group.*.particular_amt.required' => 'One of the particular amount field is required',
            'cv_item_group.*.particular_amt.regex' => 'One of the particular amount field is invalid. (use XX.XX format) ',
            'cv_item_group.*.attachment.mimes' => 'One of attachment is not a valid file. (use JPG, JPEG, PNG, PDF, DOC, DOCX, TXT)',
            'sign_name_*.required_with' => 'Signatory name missing.',
            'sign_position_*.required_with' => 'Signatory position missing.',
        ];
    }
}
