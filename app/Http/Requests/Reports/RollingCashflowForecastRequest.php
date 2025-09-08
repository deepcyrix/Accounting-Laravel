<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;

class RollingCashflowForecastRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,code',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The report name is required.',
            'name.string' => 'The report name must be a valid string.',
            'name.max' => 'The report name must not exceed 255 characters.',
            'description.string' => 'The description must be a valid string.',
            'categories.required' => 'Please select at least one category.',
            'categories.array' => 'Invalid categories selected.',
            'categories.min' => 'Please select at least one category.',
            'categories.*.exists' => 'One or more selected categories do not exist.',
        ];
    }
}
