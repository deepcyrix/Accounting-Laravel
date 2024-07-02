<?php

namespace App\Http\Requests\Masterlist;

use Illuminate\Foundation\Http\FormRequest;

class CustomerAddressNullStoreRequest extends FormRequest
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
            'customer_edit_id' => 'nullable|exists:customers,id',
            'address_id' => 'nullable|exists:mysql2.addresses,id',
            'company_name' => 'nullable|required_without:first_name|string|max:100',
            'first_name' => 'nullable|required_without:company_name|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'nullable|required_without:company_name|string|max:50',
            'email' => 'nullable|email|max:255',
            'tin' => 'nullable|regex:/^[\-0-9]+$/|min:9|max:12',
            'contact_num' => 'nullable|min:10',

            'line' => ['nullable', 'max:255', 'string'],
            'city' => ['nullable', 'max:255', 'string'],
            'region' => ['nullable', 'max:255', 'string'],
            'country' => ['nullable', 'max:255', 'string'],
            'zip' => ['nullable', 'max:255', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'company_name.required_without_all' => 'Company Field is required when First Name, Middle Name and Last Name fields are not present.',
            'company_name.string' => 'Company field must be string',
            'company_name.max' => 'Company field has reach maximum characters.',
            'first_name.required_without' => 'First Name field is required when Company field is not Present.',
            // 'first_name.required_with' => 'First Name field is required when Middle Name or Last Name fields are Present.',
            'first_name.string' => 'First Name field must be string',
            'first_name.max' => 'First Name field has reach maximum characters.',
            'middle_name.string' => 'Middle Name field must be string',
            'middle_name.max' => 'Middle Name field has reach maximum characters.',
            'last_name.required_without' => 'Last Name field is required when Company field is not Present.',
            // 'last_name.required_with' => 'Last Name field is required when Middle Name or First Name fields are Present.',
            'email.email' => 'Email field invalid format of email.',
            'tin.min' => 'TIN field must be at least 9 entry.',
            'tin.max' => 'TIN field has reach maximum characters.',
            'contact_num.min' => 'Contact Num field must be at least 10 entry.',
            // 'Address Type.required_with' => 'Address Type field is required when any Address related fields are present.',
            // 'Address Type.string' => 'Address Type field must be string',
            'line.required_with' => 'Address Line field is required when any Address related fields are present.',
            'line.string' => 'Address Line field must be string',
            'line.max' => 'Address Line field has reach maximum characters.',
            'city.string' => 'City field must be string',
            'city.max' => 'City field has reach maximum characters.',
            'region.string' => 'Region field must be string',
            'region.max' => 'Region field has reach maximum characters.',
            // 'country.required_with' => 'Country field is required when any Address related fields are present.',
            'country.string' => 'Country field must be string',
            'country.max' => 'Country field has reach maximum characters.',
            'zip.numeric' => 'Zip field must be a number',
            'zip.max' => 'Zip field has reach maximum characters.',
        ];
    }
}
