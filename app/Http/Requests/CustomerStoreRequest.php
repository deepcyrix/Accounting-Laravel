<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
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
            'organization_id' => 'required|exists:mysql2.organizations,id',
            'address_id' => 'nullable|exists:mysql2.addresses,id',
            'company_name' => 'nullable|required_without:first_name|string|max:50',
            'first_name' => 'nullable|required_without:company_name|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'nullable|required_without:company_name|string|max:50',
            'email' => 'required|email|max:50',
            'tin' => 'required|alpha_num|max:12',
            'contact_num' => 'nullable|alpha_num',

            'line' => ['required', 'max:255', 'string'],
            'city' => ['required', 'max:255', 'string'],
            'region' => ['required', 'max:255', 'string'],
            'country' => ['required', 'max:255', 'string'],
            'zip' => ['required', 'max:255', 'string'],
        ];
    }
}
