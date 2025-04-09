<?php

namespace App\Http\Requests\Invoices;

use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Invoice;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class CollectionHistoryStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'amount' => $this->parseMoney($this->input('amount')),
        ]);
    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cipher' => 'required|string',
            'date' => 'required|date',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'type' => 'required|string|in:'.implode(",", CollectionHistory::ALLOWED_COLLECTIBLE_TYPES),
            'reference' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:255',
            'inv_type' => 'string|in:sales-invoices,service-invoices,progress-billing-invoices',
            'other_notes' => 'nullable|string|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'cipher.required' => 'The cipher field is required.',
            'cipher.string' => 'The cipher must be a string.',

            'date.required' => 'The date field is required.',
            'date.date' => 'Please provide a valid date.',

            'amount.required' => 'The amount field is required.',
            'amount.numeric' => 'The amount must be a number.',
            'amount.regex' => 'The amount format is invalid. Use up to two decimal places.',

            'type.required' => 'The type field is required.',
            'type.string' => 'The type must be a string.',
            'type.in' => 'The selected type is invalid.',

            'reference.required' => 'The reference field is required.',
            'reference.string' => 'The reference must be a string.',
            'reference.max' => 'The reference may not be greater than 255 characters.',

            'remarks.string' => 'The remarks must be a string.',
            'remarks.max' => 'The remarks may not be greater than 255 characters.',

            'inv_type.string' => 'The invoice type must be a string.',
            'inv_type.in' => 'The selected invoice type is invalid. Choose from sales-invoices, service-invoices, or progress-billing-invoices.',

            'other_notes.string' => 'The other notes must be a string.',
            'other_notes.max' => 'The other notes may not be greater than 255 characters.',
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function($validator){
            $invoice = Invoice::whereCode(decrypt($this->cipher))->firstOrFail();

            $current_status = $invoice->currentStatus()->name;
            if ($current_status == 'Fully collected') {
                $validator->errors()->add('invoice', "The collection process for invoice #$invoice->code has already been completed.");
                return;
            }
        });
    }
}
