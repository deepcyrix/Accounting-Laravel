<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class AckReceiptStoreRequest extends FormRequest
{
    #[Override]
    public function prepareForValidation()
    {

        if ($this->input('selectedOption')) {
            [$type, $id] = explode(':', $this->input('selectedOption'), 2);

            $this->merge([
                'selectedType' => $type,
                'selectedId' => $id,
            ]);
        }

    }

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
            'code_optional' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9 _\-()]+$/'],
            'organization_branch_id' => ['nullable', Rule::exists('mysql2.organization_branches', 'id')->where('organization_id', auser()->active_organization_id)],
            'received_from' => 'required|max:255|string',
            'amount' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
            // 'bank_id' => 'nullable|exists:mysql2.banks,id',
            'project_id' => 'nullable|exists:projects,id',
            'type' => 'nullable|required_with:project_id|in:guarantee_deposit,downpayment,customer_deposit,border_payments,rental,hotel_package,milestone_payment',
            // 'branch' => 'nullable|max:255|string',
            'reference' => 'nullable|max:255|string',
            'terms' => 'nullable|required_if:purpose,null|max:2000|string',
            'purpose' => 'nullable|required_if:terms,null|max:2000|string',
            // 'receiver' => 'required|max:255|string',
            // 'receiver_position' => 'nullable|max:255|string',
            // 'received_date' => 'required|date',
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'code_optional.max' => 'Reference code must not exceed 30 characters.',
            'code_optional.regex' => 'Reference code may only contain letters, numbers, spaces, underscores, dashes, and parentheses.',
            'received_from.required' => 'Received from field is required',
            'received_from.max' => 'Received from field must not exceed :max characters.',
            'received_from.string' => 'Received from field invalid format',
            'amount.required' => 'Amount is required.',
            'amount.regex' => 'Amount invalid format. (use XX.XX format)',
            'amount.max' => 'Amount must not exceed hundred trillion digits.',
            // 'bank_id.exists' => 'Bank does not exists.',

            'project_id.exists' => 'Project does not exists.',

            'type.required_with' => 'Please select a type when a project is chosen.',
            'type.in' => 'The selected type must be either Guarantee Deposit, Downpayment, Customer Deposit, Border Payments, Rental, Hotel Package, or Milestone Payment.',

            'branch.max' => 'Branch field must not exceed :max characters',
            'branch.string' => 'Branch field invalid format',
            'reference.max' => 'Reference field must not exceed :max characters',
            'reference.string' => 'Reference field invalid format',
            'terms.max' => 'Terms field must not exceed :max characters',
            'terms.required_if' => 'Terms is required',
            'purpose.max' => 'Purpose field must not exceed :max characters',
            'purpose.required_if' => 'Purpose is required',
            // 'receiver.required' => 'Receiver is required',
            // 'receiver.max' => 'Receiver must not exceed :max characters',
            // 'receiver.string' => 'Receiver invalid format',
            // 'receiver_position.max' => 'Receiver Position must not exceed :max characters',
            // 'receiver_position.string' => 'Receiver Position invalid format',
            // 'received_date.required' => 'Received Date is required',
            // 'received_date.date' => 'Received Date invalid format.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
