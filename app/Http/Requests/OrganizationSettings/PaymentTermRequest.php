<?php

namespace App\Http\Requests\OrganizationSettings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentTermRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('payment_terms', 'name')->ignore($this->payment_term)
            ],
            'number_in_days' => 'required|integer|min:1|max:365',
            'is_global' => [
                'nullable',
                'boolean',
                // function($attribute, $value, $fail) {
                //     // Assuming there's a relation with PaymentTerms for the current organization
                //     $organization = auser()->organization;
                //     $hasGlobalTerm = $organization->paymentTerms()->where('is_global', true)->exists();
    
                //     if ($hasGlobalTerm) {
                //         $fail('The term cannot be set to global as another payment term is already global.');
                //     }
                // }
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => "Payment Term Name is required.",
            'name.string' => "Payment Term Name must be a Text.",
            'name.unique' => "Payment Term Name is already taken.",
            'name.max' => "Payment Term Name must not exceed :max characters.",
            'number_in_days.required' => "Number in Days field is required.",
            'number_in_days.integer' => "Number in Days field must be number.",
            'number_in_days.min' => "Number in Days must be at least :min.",
            'number_in_days.max' => "Number in Days must not exceed :max.",
            'is_global.boolean' => 'Invalid value on Global setting',
        ];
    }
}
