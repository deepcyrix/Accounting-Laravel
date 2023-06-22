<?php

namespace App\Http\Requests\Portal;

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
        return [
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
        ];
    }
}
