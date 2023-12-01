<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceItemUpdateRequest extends FormRequest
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
            'name' => ['required', 'max:255', 'string'],
            'description' => ['required', 'max:255', 'string'],
            'unit' => ['nullable', 'max:255', 'string'],
            'duration' => ['nullable', 'max:255', 'numeric'],
            'amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'kind' => ['required', 'string', 'in:exvat,incvat'],
            'vat_type' => ['required', 'string', 'in:VATable,VAT Zero_Rated,VAT Exempt,Non-VAT'],
        ];
    }
}
