<?php

namespace App\Http\Requests\Portal;

use App\Rules\OrderItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;

class SalesOrderUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'total_amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'status' => 'required|in:draft,sent',
            'customer_id' => 'required|exists:customers,id',
            'so_lines' => ['required', new OrderItemJsonRule],
        ];
    }
}
