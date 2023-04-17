<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class PrfReviewRequest extends FormRequest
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
            'cipher' => 'required|string',
            'exp_item_group' => 'required_if:request_type,re,ip|array|min:1',
            'vatable' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'vatz' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'vatx' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'subpurchases' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'vat' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'nqv' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'total' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'ewt' => 'nullable|regex:/^\d+(\.\d{1,2})?$/',
            'lewt_amt' => 'nullable|regex:/^\d+(\.\d{1,2})?$/'
        ];
    }
}
