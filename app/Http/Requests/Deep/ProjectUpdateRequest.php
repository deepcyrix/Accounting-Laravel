<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class ProjectUpdateRequest extends FormRequest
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
        $rules = [
            // 'start' => 'required|date',
            // 'due' => 'required|date',
            'name' => 'required|string',
            'customer_id' => 'nullable|numeric|exists:customers,id',
            'vendor_id' => 'nullable|array|min:1',
            'remarks' => 'nullable|string',
        ];

        return $rules;
    }
}
