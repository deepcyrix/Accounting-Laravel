<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressUpdateRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'module' => ['required', 'string'],
            'type' => ['required', 'in:primary,billing,others'],
            'selentries' => 'required|array|min:1',
            'line' => ['required', 'max:255', 'string'],
            'line2' => ['nullable', 'max:255', 'string'],
            'city' => ['required', 'max:255', 'string'],
            'region' => ['required', 'max:255', 'string'],
            'country' => ['required', 'max:255', 'string'],
            'zip' => ['required', 'max:255', 'string'],
        ];
    }
}
