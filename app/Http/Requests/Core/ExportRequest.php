<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class ExportRequest extends FormRequest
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
            'file_name' => 'required|string|max:255', // Define the validation rule
        ];
    }

    public function messages()
    {
        return [
            'file_name.required' => 'File Name is required.',
            'file_name.string' => 'File Name must be a string.',
            'file_name.max' => 'File Name has reach the maximum characters.',
        ];
    }
}
