<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class PcvUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'nullable|date',
            'total_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'status' => 'required|in:draft,submitted,approved',
            'payer' => 'required|max:255|string',
            'received_payment' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }
}
