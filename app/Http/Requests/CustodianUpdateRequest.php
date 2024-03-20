<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustodianUpdateRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:255', Rule::unique('custodians', 'email')->ignore($this->custodian)],
            'contact_num' =>  ['nullable', 'max:255', 'string', Rule::unique('custodians', 'contact_num')->ignore($this->custodian)],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name field is required',
            'name.max' => 'Name has reached maximum characters',
            'email.unique' => 'Email has already been taken.',
            'contact_num' => 'Contact Number has already been taken',
        ];
    }
}
