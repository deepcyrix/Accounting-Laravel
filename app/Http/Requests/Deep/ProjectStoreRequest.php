<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class ProjectStoreRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:vendor,customer',
            'customer_id' => 'required_if:type,customer|nullable|numeric|exists:customers,id',
            'vendor_id' => 'required_if:type,vendor|nullable|numeric|exists:vendors,id',
            'remarks' => 'nullable|string',
        ];

        return $rules;
    }
}
