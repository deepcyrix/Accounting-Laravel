<?php

namespace App\Http\Requests\Outflows;

use Illuminate\Foundation\Http\FormRequest;

class SliTransactionImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'import_file' => ['required', 'file', 'mimes:csv,xls,xlsx', 'max:30720'],
        ];
    }

    public function messages(): array
    {
        return [
            'import_file.required' => 'Select a CSV or Excel file to import.',
            'import_file.mimes' => 'The import file must be a CSV or Excel file.',
            'import_file.max' => 'The import file must not exceed 30 MB.',
        ];
    }
}
