<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'module' => ['required', 'string'],
            'type' => ['required', 'in:primary,billing,others'],
            'selentries' => 'required|array|min:1',
            'line' => ['required', 'max:255', 'string'],
            'line' => ['nullable', 'max:255', 'string'],
            'city' => ['required', 'max:255', 'string'],
            'region' => ['required', 'max:255', 'string'],
            'country' => ['required', 'max:255', 'string'],
            'zip' => ['required', 'max:255', 'string'],
        ];
    }
}
