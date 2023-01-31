<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PettyCashVoucherUpdateRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'date' => 'nullable|date',
            'total_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'status' => 'required|in:draft,submitted,approved',
            'payer' => 'required|max:255|string',
            'received_payment' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }
}
