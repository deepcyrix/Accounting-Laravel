<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class AckReceiptStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'received_from' => ['required', 'max:255', 'string'],
            'amount' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
            'bank_id' => ['nullable', 'exists:mysql2.banks,id'],
            'branch' => ['nullable', 'max:255', 'string'],
            'reference' => ['nullable', 'max:255', 'string'],
            'terms' => ['nullable', 'max:1000', 'string'],
            'purpose' => ['required', 'max:1000', 'string'],
            'receiver' => ['required', 'max:255', 'string'],
            'receiver_position' => ['nullable', 'max:255', 'string'],
            'received_date' => ['required', 'date'],
        ];
    }
}
