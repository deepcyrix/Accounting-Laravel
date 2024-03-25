<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductItemStoreRequest extends FormRequest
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
            'duration' => ['nullable', 'max:99999', 'numeric'],
            'amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            'kind' => ['required', 'string', 'in:exvat,incvat'],
            'vat_type' => ['required', 'string', 'in:VATable,VAT Zero_Rated,VAT Exempt,Non-VAT'],
            'product_breakdown_group' => ['nullable', 'array'],
            'product_breakdown_group.*.breakdown_description' => ['nullable', 'max:9999'],
            'product_breakdown_group.*.qty' => ['nullable', 'max:9999'],
        ];
    }

    public function messages()
    {
        return [
            'amount.max' => 'Amount must not exceed hundred trillion digits.',
            'product_breakdown_group.*.breakdown_description.max' => 'Please limit the breakdown description to 9999 characters.',
            'product_breakdown_group.*.quantity.max' => 'Please limit the breakdown quantity to 9999 characters.',
        ];
    }

    public function hasProductBreakdownGroup()
    {
        $productBreakdown = $this->product_breakdown_group;

        if ($productBreakdown == null) {
            return false;
        }

        if (is_array($productBreakdown) && count($productBreakdown) > 0) {
            return true;
        }

        return false;
    }
}
