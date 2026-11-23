<?php

namespace App\Http\Requests\Invoices;

use App\Rules\Inflows\InvoiceItemRule;
use App\Rules\InvoiceItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceStoreRequest extends FormRequest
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

    public function prepareForValidation()
    {
        $item_group = $this->input('item_group', []);
        foreach ($item_group as $index => $item) {
            if (isset($item["quantity"])) {
                $item_group[$index]["quantity"] = $this->parseMoney($item["quantity"]);
            }
            if (isset($item["unit_cost"])) {
                $item_group[$index]["unit_cost"] = $this->parseMoney($item["unit_cost"]);
            }
            if (isset($item["subtotal"])) {
                $item_group[$index]["subtotal"] = $this->parseMoney($item["subtotal"]);
            }
            if (isset($item["discounts"])) {
                foreach($item['discounts'] as $dIndex => $discount) {
                    $item_group[$index]["discounts"][$dIndex]["discount_amount"] = $this->parseMoney($discount["discount_amount"]);
                    $item_group[$index]['discounts'][$dIndex]['discount_value'] = $this->parseMoney($discount['discount_value']);
                }
            }
            $item_group[$index] = array_merge($item_group[$index], ['category' => $this->category]);
        }

        $this->merge([
            'item_group' => $item_group,
            'ewt' => $this->parseMoney($this->input('ewt')),
            'subtotal_amount' => $this->parseMoney($this->input('subtotal_amount')),
            'discount_total_vat_inc' => $this->parseMoney($this->input('discount_total_vat_inc')),
            'discount_value' => $this->parseMoney($this->input('discount_value')),
            'discount_amount' => $this->parseMoney($this->input('discount_amount')),
            'vat_sales' => $this->parseMoney($this->input('vat_sales')),
            'vat_zero_rated' => $this->parseMoney($this->input('vat_zero_rated')),
            'vat_exempt' => $this->parseMoney($this->input('vat_exempt')),
            'non_vat' => $this->parseMoney($this->input('non_vat')),
            'subtotal_sales' => $this->parseMoney($this->input('subtotal_sales')),
            'vat' => $this->parseMoney($this->input('vat')),
            'total_lewt' => $this->parseMoney($this->input('total_lewt')),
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'sales_order_id' => 'nullable|string',
            'inv_date' => 'required|date',
            'due_date' => 'required|date',
            'tax_code_id' => 'nullable|exists:mysql2.tax_codes,id',
            'customer_id' => 'required|exists:customers,id',
            'organization_branch_id' => [
                'nullable',
                Rule::exists('mysql2.organization_branches', 'id')
                    ->where('organization_id', auser()->active_organization_id),
            ],
            'project_id' => 'nullable|exists:projects,id',
            'code_optional' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9 _\-()]+$/'],
            'private_notes' => 'nullable|min:3|max:3000',
            'public_notes' => 'nullable|min:3|max:3000',
            'invStatus' => 'required|string|in:draft,sent,direct',

            'ewt' => ['nullable', 'regex:/^\d+(\.\d{1,2})?$/'],
            'total_lewt' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],

            'item_group' => [
                'required',
                'array',
                'min:1',
                new InvoiceItemRule()
            ],
            'item_group.*.tax_code_id' => ['nullable', 'integer', 'exists:mysql2.tax_codes,id'],

            // VAT Breakdown
            'subtotal_amount' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'gt:0'],
            'discount_total_vat_inc' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'lte:subtotal_amount'],
            'discount_value' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'gte:0'],
            'discount_amount' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/', 'gte:0'],
            'discount_type' => ['nullable', 'string', 'in:percent,amount'],
            'vat_sales' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_zero_rated' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_exempt' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'non_vat' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'subtotal_sales' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat' => ['nullable', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
        ];
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'inv_date.required' => 'Invoice date is required',
            'inv_date.date' => 'Invoice date entered invalid format.',
            'due_date.required' => 'Invoice due date is required',
            'due_date.date' => 'Invoice due date entered invalid format.',
            'tax_code_id.exists' => "Tax Code doesn't exists.",
            'customer_id.required' => 'Customer is required',
            'customer_id.exists' => "Customer doesn't exist.",
            // 'project_id.required' => 'Project field is required.',
            'project_id.exists' => "Project doesn't exist.",
            'code_optional.max' => 'Reference code must not exceed 30 characters.',
            'code_optional.regex' => 'Reference code may only contain letters, numbers, spaces, underscores, dashes, and parentheses.',
            'private_notes.min' => 'Private Notes must be at least :min characters.',
            'private_notes.max' => 'Private Notes must not exceed :max characters.',
            'public_notes.min' => 'Public Notes must be at least :min characters.',
            'public_notes.max' => 'Public Notes must not exceed :max characters.',

            'subtotal_amount.required' => 'The subtotal amount is required.',
            'subtotal_amount.numeric' => 'The subtotal amount must be a valid number.',
            'subtotal_amount.regex' => 'The subtotal amount must be a valid monetary value (up to 2 decimal places).',
            'subtotal_amount.gt' => 'Subtotal amount must be greater than 0.',

            'discount_total_vat_inc.required' => 'The total discount amount is required.',
            'discount_total_vat_inc.numeric' => 'The total discount amount must be a valid number.',
            'discount_total_vat_inc.regex' => 'The total discount amount must be a valid monetary value (up to 2 decimal places).',
            'discount_total_vat_inc.lte' => 'The total discount amount must not exceed the subtotal amount.',

            'discount_value.numeric' => 'The discount value must be a valid number.',
            'discount_value.regex'   => 'The discount value must have at most 2 decimal places.',
            'discount_value.gte'     => 'The discount value must be zero or greater.',

            'discount_amount.numeric' => 'The computed discount amount must be a valid number.',
            'discount_amount.regex'   => 'The discount amount must have at most 2 decimal places.',
            'discount_amount.gte'     => 'The discount amount must be zero or greater.',

            'discount_type.in' => 'The discount type must be either percentage or fixed amount.',


            'vat_sales.numeric' => 'The VAT sales must be a valid number.',
            'vat_sales.regex' => 'The VAT sales must be a valid monetary value (up to 2 decimal places).',

            'vat_zero_rated.numeric' => 'The VAT zero-rated amount must be a valid number.',
            'vat_zero_rated.regex' => 'The VAT zero-rated amount must be a valid monetary value (up to 2 decimal places).',

            'vat_exempt.numeric' => 'The VAT exempt amount must be a valid number.',
            'vat_exempt.regex' => 'The VAT exempt amount must be a valid monetary value (up to 2 decimal places).',

            'non_vat.numeric' => 'The non-VAT amount must be a valid number.',
            'non_vat.regex' => 'The non-VAT amount must be a valid monetary value (up to 2 decimal places).',

            'subtotal_sales.required' => 'The subtotal sales amount is required.',
            'subtotal_sales.numeric' => 'The subtotal sales amount must be a valid number.',
            'subtotal_sales.regex' => 'The subtotal sales amount must be a valid monetary value (up to 2 decimal places).',

            'vat.numeric' => 'The VAT amount must be a valid number.',
            'vat.regex' => 'The VAT amount must be a valid monetary value (up to 2 decimal places).',

            'total_lewt.numeric' => 'The total amount due for withholding tax agent must be a valid number.',
            'total_lewt.regex' => 'The total amount due for withholding tax agent must be a valid monetary value (up to 2 decimal places).',


        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
