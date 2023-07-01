<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'organization_id' => ['required', 'exists:mysql2.organizations,id'],
            'address_id' => ['nullable', 'exists:mysql2.addresses,id'],
            'company_name' => ['nullable', 'required_without:first_name', 'string', 'max:50'],
            'first_name' => ['nullable', 'required_without:company_name', 'string', ,'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'last_name' => ['nullable', 'required_without:company_name', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:50'],
            'tin' => ['required', 'alpha_num', 'max:12'],
        ];
    }
}
