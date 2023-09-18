<?php

namespace App\Http\Requests;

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
            'company_name' => 'nullable|required_without:first_name|string|max:50',
            'first_name' => 'nullable|required_without:company_name|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'nullable|required_without:company_name|string|max:50',
            'email' => 'required|email|max:50',
            'tin' => 'required|regex:/^[\-0-9]+$/|min:9|max:12',
            'contact_num' => 'nullable|regex:/^[\+\-]?\d{10,}$/|min:10',

            'isBackend' => 'nullable|boolean',
            'line' => ['required_without:isBackend', 'max:255', 'string'],
            'city' => ['required_without:isBackend', 'max:255', 'string'],
            'region' => ['required_without:isBackend', 'max:255', 'string'],
            'country' => ['required_without:isBackend', 'max:255', 'string'],
            'zip' => ['required_without:isBackend', 'max:255', 'string'],
        ];
    }
}
