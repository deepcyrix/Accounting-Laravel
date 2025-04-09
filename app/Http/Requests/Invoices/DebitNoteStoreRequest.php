<?php

namespace App\Http\Requests\Invoices;

use App\Models\Inflows\Invoice;
use App\Rules\Inflows\DebitNoteItemJsonRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class DebitNoteStoreRequest extends FormRequest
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
        $form_type = 'create';
        if ($this->route()->getName() === 'portal.debit-notes.store') {
            $form_type = 'create';
        }
        if ($this->route()->getName() === 'portal.debit-notes.update') {
            $form_type = 'edit';
        }
        $this->merge([
            'form_type' => $form_type
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'debit_date' => 'required|date',
            'receiver_name' => 'required|string|max:255|min:2',
            'receiver_address' => 'nullable|min:3|max:3000',
            'issuer_first_name' => 'required|string|max:255|min:2',
            'issuer_last_name' => 'required|string|max:255|min:2',
            'issuer_title' => 'nullable|string|max:255|min:2',
            'issuer_organization' => 'nullable|string|max:255|min:2',
            'submit_status' => 'required|string|in:draft,for_approval',
            'repeater_debit_items' => ['required', new DebitNoteItemJsonRule],
            'reason' => 'required|min:3|max:3000',
            'total_amount' => 'required|numeric',
            'amount_type' => 'required_if:form_type,create|in:decrease,increase',
        ];
    }

    public function messages(): array
    {
        return [
            'debit_date.required' => 'The debit date is required.',
            'debit_date.date' => 'The debit date must be a valid date.',

            'receiver_name.required' => 'The receiver name is required.',
            'receiver_name.string' => 'The receiver name must be a valid text.',
            'receiver_name.max' => 'The receiver name must not exceed 255 characters.',
            'receiver_name.min' => 'The receiver name must be at least 2 characters.',

            'receiver_address.max' => 'The receiver address must not exceed 3000 characters.',
            'receiver_address.min' => 'The receiver address must be at least 3 characters.',

            'issuer_first_name.required' => "The issuer’s first name is required.",
            'issuer_first_name.string' => "The issuer’s first name must be a valid text.",
            'issuer_first_name.max' => "The issuer’s first name must not exceed 255 characters.",
            'issuer_first_name.min' => "The issuer’s first name must be at least 2 characters.",

            'issuer_last_name.required' => "The issuer’s last name is required.",
            'issuer_last_name.string' => "The issuer’s last name must be a valid text.",
            'issuer_last_name.max' => "The issuer’s last name must not exceed 255 characters.",
            'issuer_last_name.min' => "The issuer’s last name must be at least 2 characters.",

            'issuer_position.string' => "The issuer’s position must be a valid text.",
            'issuer_position.max' => "The issuer’s position must not exceed 255 characters.",
            'issuer_position.min' => "The issuer’s position must be at least 2 characters.",

            'issuer_organization.string' => "The issuer’s organization must be a valid text.",
            'issuer_organization.max' => "The issuer’s organization must not exceed 255 characters.",
            'issuer_organization.min' => "The issuer’s organization must be at least 2 characters.",

            'submit_status.required' => 'The submission status is required.',
            'submit_status.string' => 'The submission status must be a valid text.',
            'submit_status.in' => 'The submission status must be either "Draft" or "For Approval".',

            'repeater_debit_items.required' => 'At least one debit item is required.',
            
            'reason.min' => 'The reason must be at least 3 characters long.',
            'reason.max' => 'The reason must not exceed 3000 characters.',

            'total_amount.required' => 'Debit amount is required.',

            'amount_type.required_if' => 'Please select whether the amount should be increased or decreased.',
            'amount_type.in' => 'The selected amount type is invalid. Choose either "Increase" or "Decrease".',
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $invoice = Invoice::where('id', decrypt($this->route()->parameter('invoice')))->first();

            if (!$invoice) {
                $validator->errors()->add('invoice', 'The specified invoice does not exist.');
                return;
            }

            // Validation for total_amount not to exceed current invoice balance
            if ($invoice->balance < $this->total_amount && $this->amount_type == 'decrease') {
                $validator->errors()->add('total_amount', 'The total amount cannot exceed the invoice balance of ' . number_format($invoice->balance, 2));
            }
        });
    }

    /**
     * Get the "after" validation callables for the request.
     */
    // public function after(): array
    // {
    //     $invoice = Invoice::where('id', decrypt($this->route()->parameter('invoice')))->firstOrFail();
    //     return [
    //         function (Validator $validator) {

    //         }
    //     ];
    // }
}
