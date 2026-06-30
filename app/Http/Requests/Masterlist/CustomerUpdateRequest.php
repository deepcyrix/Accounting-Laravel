<?php

namespace App\Http\Requests\Masterlist;

use Illuminate\Foundation\Http\FormRequest;

class CustomerUpdateRequest extends FormRequest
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
            'customer_edit_id' => 'nullable|exists:customers,id|different:id',
            'address_id' => 'nullable|exists:mysql2.addresses,id',
            'company_name' => 'nullable|required_without:first_name|string|max:100',
            'first_name' => 'nullable|required_without:company_name|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'nullable|required_without:company_name|string|max:50',
            'email' => 'required|email|max:255',
            'tin' => 'required|regex:/^[\-0-9]+$/|min:9|max:15',
            'contact_num' => 'nullable|regex:/^[\+\-]?\d{10,}$/|min:10',
        ];
    }
}
