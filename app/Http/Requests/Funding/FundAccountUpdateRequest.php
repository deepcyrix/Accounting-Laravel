<?php

namespace App\Http\Requests\Funding;

use Illuminate\Foundation\Http\FormRequest;

class FundAccountUpdateRequest extends FormRequest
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
            'custodian_id' => 'required|exists:custodians,id',
            'currency_id' => 'required|exists:mysql2.currencies,id',
            'category' => 'required|in:revolving,petty-cash',
            'purpose' => 'required|max:255|string',
            'label' => 'nullable|max:255|string',
        ];
    }
}
