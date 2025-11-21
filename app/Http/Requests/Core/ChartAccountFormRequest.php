<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class ChartAccountFormRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
            // 'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'parent_id' => [
                'required', 
                'exists:chart_accounts,id'
                // new DecryptAndCheckIfExists('categories', 'id', 'Parent Category not found.')
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The account name is required.',
            'name.string' => 'The account name must be a valid text.',
            'name.max' => 'The account name must not exceed 30 characters.',

            'description.string' => 'The description must be a valid text.',

            // 'color.required' => 'A color is required for the category.',
            // 'color.regex' => 'The color must be a valid hex code (e.g., #206bc4).',

            'parent_id.required' => 'The selected parent account does not exist.',
            'parent_id.exists' => 'The selected parent account does not exist.',
        ];
    }
}
