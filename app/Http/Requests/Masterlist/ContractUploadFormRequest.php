<?php

namespace App\Http\Requests\Masterlist;

use Illuminate\Foundation\Http\FormRequest;

class ContractUploadFormRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            // 'project_cipher' => 'required|string',
            'name' => 'required|string|max:100',
            'doc_type' => 'required|string|in:agreement,amendment,addendum',
            'contract_date' => 'required|date',
            'is_active' => 'required|boolean',
            'remarks' => 'nullable|string',
            // 'contract_file' => 'required|file|mimes:pdf,docx,doc',
            'contract_file' => [
                'nullable',
                'required_without:document_link',
                'file',
                'max:10240', // 10 MB
                'mimes:pdf,docx,doc',
            ],
            'document_link' => [
                'nullable',
                'required_without:contract_file',
                'url',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // 'project_cipher.required' => 'The project is required.',
            // 'project_cipher.string' => 'The project must be a valid string.',

            'name.required' => 'The file name is required.',
            'name.string'   => 'The file name must be a valid string.',
            'name.max'      => 'The file name must not exceed 100 characters.',

            'doc_type.required' => 'The document type is required.',
            'doc_type.string' => 'The document type must be a valid string.',
            'doc_type.in' => 'The document type must be one of: agreement, amendment, or addendum.',

            'contract_date.required' => 'The contract date is required.',
            'contract_date.date' => 'The contract date must be a valid date.',

            'is_active.required' => 'The status (active/inactive) is required.',
            'is_active.boolean' => 'The status must be true or false.',

            'remarks.string' => 'The remarks must be a string.',

            'contract_file.required_without' => 'You must either upload a contract file or provide a document link.',
            'contract_file.file' => 'The contract file must be a valid file.',
            'contract_file.mimes' => 'The contract file must be a file of type: PDF, DOCX, or DOC.',
            'contract_file.max' => 'The contract file may not be greater than 10MB.',

            'document_link.required_without' => 'You must either provide a document link or upload a contract file.',
            'document_link.url' => 'The document link must be a valid URL.',
        ];
    }
}
