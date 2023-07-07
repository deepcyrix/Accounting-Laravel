<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceIncUpdateRequest extends FormRequest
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
            'inv_date' => 'required|date',
            'due_date' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'project_id' => 'nullable|exists:projects,id',
            'ptd' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'invStatus' => 'required|string|in:draft,submitted',
            'invLines' => 'required|json',
            // 'approver_id' => 'required_if:invStatus,submitted',
            'subtotal' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vatable' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vatz' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vatx' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'vat' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'total' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }

    public function messages()
    {
        return [
            'subtotal.regex' => 'Subtotal invalid format. (use $XX.XX format)',
            'vatable.regex' => 'Vatable invalid format. (use $XX.XX format)',
            'vatz.regex' => 'Vatz invalid format. (use $XX.XX format)',
            'vatx.regex' => 'Vatx invalid format. (use $XX.XX format)',
            'vat.regex' => 'Vat invalid format. (use $XX.XX format)',
            'total.regex' => 'Total invalid format. (use $XX.XX format)',
        ];
    }
}
