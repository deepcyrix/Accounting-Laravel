<?php

namespace App\Http\Requests\Masterlist;

use Illuminate\Foundation\Http\FormRequest;

class ContractFileUpdateRequest extends FormRequest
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
            'project_cipher' => 'required|string',
            'doc_type' => 'required|string|in:agreement,amendment,addendum',
            'contract_date' => 'required|date',
            'is_active' => 'required|boolean',
            'remarks'   => 'nullable|string',
            'contract_file' => 'nullable|file|mimes:pdf,docx,doc',
        ];
    }
}
