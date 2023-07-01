<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class ReimbursementStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'caid' => 'required|numeric',
            'type' => 'string|in:ca,pca',
            'cash_reimbursed' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'reimburser' => 'required|string',
            'reimbursed_date' => 'required|date',
        ];
    }
}
