<?php

namespace App\Http\Requests\Core;

use Illuminate\Foundation\Http\FormRequest;

class UploadFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'entity_upload_file' => [
                'nullable',
                'required_without:entity_document_link',
                'file',
                'max:10240', // 10 MB
                'mimes:pdf',
            ],
            'entity_document_link' => [
                'nullable',
                'required_without:entity_upload_file',
                'url',
                'active_url',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'entity_upload_file.required_without' => 'Please upload a file or enter a document link.',
            'entity_upload_file.file' => 'The uploaded file must be a valid file.',
            'entity_upload_file.max' => 'The uploaded file must not exceed 10 MB.',
            'entity_upload_file.mimes' => 'Only PDF files are allowed.',

            'entity_document_link.required_without' => 'Please enter a document link or upload a file.',
            'entity_document_link.url' => 'The document link must be a valid URL (e.g., https://example.com).',
            
            'entity_document_link.active_url' => 'The document link must be an active URL that can be reached from the internet.',
        ];
    }
}
