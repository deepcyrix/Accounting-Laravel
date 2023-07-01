<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class CashReturnStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'caid' => ['required', 'numeric'],
            'type' => ['string', 'in:ca,pca'],
            'cash_returned' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
            'receiver' => ['required', 'string'],
            'returned_date' => ['required', 'date'],
        ];
    }
}
