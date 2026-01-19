<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class ReviewFormRequest extends FormRequest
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
            'decision' => 'required|string|in:comment,approved,needs_revision,reviewed',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required' => 'Please select a decision option.',
            'decision.in' => 'The selected decision is invalid.',
            
            'description.string' => 'The description must be a valid text.',
            // 'description.max' => 'The description may not be greater than 1000 characters.',
        ];
    }
}
