<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustodianStoreRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'email' => 'required|unique:custodians,email|email',
            'contact_num' => 'nullable|unique:custodians,contact_num|max:255|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => "Name field is required",
            'name.max' => 'Name has reached maximum characters',
            'email.unique' => 'Email has already been taken.',
            'contact_num' => 'Contact Number has already been taken',
        ];
    }
}
