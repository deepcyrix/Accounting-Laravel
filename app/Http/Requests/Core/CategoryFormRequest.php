<?php

namespace App\Http\Requests\Core;

use App\Rules\DecryptAndCheckIfExists;
use Illuminate\Foundation\Http\FormRequest;

class CategoryFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true ;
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
            // 'user_code' => [
            //     'required',
            //     'string',
            //     'max:20',
            //     // Unique within the organization
            //     \Illuminate\Validation\Rule::unique('categories', 'user_code')
            //         ->where(function ($query) {
            //             $query->where('organization_id', $this->input('organization_id'));
            //         }),
            // ],
            'description' => ['nullable', 'string'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'parent_id' => [
                'nullable', 
                'exists:categories,id'
                // new DecryptAndCheckIfExists('categories', 'id', 'Parent Category not found.')
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The category name is required.',
            'name.string' => 'The category name must be a valid text.',
            'name.max' => 'The category name must not exceed 30 characters.',

            // 'user_code.required' => 'The Code is required.',
            // 'user_code.string' => 'The Code must be a valid text.',
            // 'user_code.max' => 'The Code must not exceed 30 characters.',
            // 'user_code.unique' => 'The Code has already been taken.',

            'description.string' => 'The description must be a valid text.',

            'color.required' => 'A color is required for the category.',
            'color.regex' => 'The color must be a valid hex code (e.g., #206bc4).',

            'parent_id.exists' => 'The selected parent category does not exist.',
        ];
    }


}
