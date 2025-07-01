<?php

namespace App\Http\Requests\Outflows;

use App\Rules\DecryptAndCheckIfExists;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class AttachPrfRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $this->merge([
            'amount_allocate' => $this->parseMoney($this->input('amount_allocate')),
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
            'payment_request' => [
                'required',
                new DecryptAndCheckIfExists('payment_requests', 'code', 'Payment request not found.')
            ],
            'amount_allocate' => ['nullable','required_if:is_custom_amount,1','regex:/^\d+(\.\d{1,2})?$/','max:999999999999999.99']
        ];
    }

    public function messages(): array
    {
        return [];
    }

    public function withValidator(Validator $validator)
    {

        $validator->after(function ($validator) {
            $cipher = $this->input('cipher_input');

            try {
                $code = decrypt($cipher);
                $allocation = app($this->getModuleClass())->organizationWide()
                    ->whereCode($code)
                    ->first();

                if (!$allocation) {
                    $validator->errors()->add('cipher', 'Allocation not found.');
                    return;
                }

                $amountAllocate = $this->input('amount_allocate');
                if ($amountAllocate > $allocation->total_amt) {
                    $validator->errors()->add('amount_allocate', 'The amount exceeds the total available allocation.');
                }

            } catch (\Exception $e) {
                $validator->errors()->add('cipher', 'Invalid allocation reference.');
            }
        });
    }

    protected function getModuleClass()
    {
        // e.g. return \App\Models\BudgetAllocation::class;
        return decrypt($this->model_class); // Or inject in another way
    }
}
