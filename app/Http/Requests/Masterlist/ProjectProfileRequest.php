<?php

namespace App\Http\Requests\Masterlist;

use Illuminate\Foundation\Http\FormRequest;

class ProjectProfileRequest extends FormRequest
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
            'source' => 'required|string|in:info,contract',
            'name' => 'required_if:source,info|string',
            'status' => 'nullable|string|in:not-started,in-progress,on-hold,completed,cancelled',
            'lead' => 'nullable|string',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
            'categories' => 'nullable|array|min:1',
            'customer_id' => 'required_if:source,contract|numeric|exists:customers,id',
            // 'amount' => 'required_if:source,contract|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'exvat' => 'nullable|numeric',
            'vat' => 'nullable|numeric',
            'start_date' => 'nullable|date',
            'completion_date' => 'nullable|date',
            'contract_date' => 'nullable|date',
            'amended_date' => 'nullable|date',
            'tax_type' => 'nullable|string|in:non-vat,vat,vatz,vatx',
            'sig_client' => 'nullable|string',
            'sig_contractors' => 'nullable|array|min:1',
        ];
    }

    public function messages()
    {
        return [
            'source.required' => 'Project source is required.',
            'source.in' => 'Invalid project source selected.',

            'name.required_if' => 'Project name is required when source is set to Info.',

            'status.in' => 'Invalid project status selected.',

            'categories.array' => 'Categories must be a valid list.',
            'categories.min' => 'Please select at least one category.',

            'customer_id.required_if' => 'Customer is required when source is set to Contract.',
            'customer_id.numeric' => 'Invalid customer selected.',
            'customer_id.exists' => 'Selected customer does not exist.',

            'exvat.numeric' => 'Contract price (Ex. VAT) must be a valid number.',
            'vat.numeric' => 'VAT amount must be a valid number.',

            'start_date.date' => 'Start date must be a valid date.',
            'completion_date.date' => 'Completion date must be a valid date.',
            'contract_date.date' => 'Contract date must be a valid date.',
            'amended_date.date' => 'Amended date must be a valid date.',

            'tax_type.in' => 'Invalid tax type selected.',

            'sig_contractors.array' => 'Contractor signatories must be a valid list.',
            'sig_contractors.min' => 'Please provide at least one contractor signatory.',
        ];
    }
}
