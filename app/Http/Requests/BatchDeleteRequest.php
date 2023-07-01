<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BatchDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bulkids' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'bulkids.required' => 'No selected entries to delete.',
        ];
    }
}
