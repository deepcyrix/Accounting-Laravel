<?php

namespace App\Http\Requests\Core\Settings;

use App\Rules\Core\ValidateAssigneeCount;
use Illuminate\Foundation\Http\FormRequest;

class SaveAssigneeSettingsRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $documentType = $this->input('documentType');
        $reviewerRequestPolicy = [
            'min_assignable' => $this->input('reviewer_min_assignable') ?? 0,
            'max_assignable' => $this->input('reviewer_max_assignable') ?? 0,
        ];

        $approverRequestPolicy = [
            'min_assignable' => $this->input('approver_min_assignable') ?? 0,
            'max_assignable' => $this->input('approver_max_assignable') ?? 0,
        ];


        // Skip validation
        if (!$this->input('is_enabled')) {
            return [
                'documentType' => 'required|string',
                // Reviewer Policy
                'reviewer_min_assignable' => 'required|integer|max:6|min:1',
                'reviewer_max_assignable' => 'nullable|integer|max:6|gte:reviewer_min_assignable',
                'reviewer_required_count' => 'nullable|integer|min:1|max:6|gte:reviewer_min_assignable',

                // Approver Policy
                'approver_min_assignable' => 'required|integer|max:6|min:1',
                'approver_max_assignable' => 'nullable|integer|max:6|gte:approver_min_assignable',
                'approver_required_count' => 'nullable|integer|min:1|max:6|gte:approver_min_assignable',
            ];
        }

        return [
            'documentType' => 'required|string',
            'reviewers' => [
                'nullable',
                'array',
                new ValidateAssigneeCount(
                    type: 'reviewer', 
                    documentType: $documentType,
                    requestInput: $reviewerRequestPolicy
                ),
            ],
            'reviewers.*' => 'integer|exists:mysql2.users,id',
            'approvers' => [
                'nullable',
                'array',
                new ValidateAssigneeCount(
                    type: 'approver', 
                    documentType: $documentType,
                    requestInput: $approverRequestPolicy
                ),
            ],
            'approvers.*' => 'integer|exists:mysql2.users,id',
            // Reviewer Policy
            'reviewer_min_assignable' => 'required|integer|max:6|min:1',
            'reviewer_max_assignable' => 'nullable|integer|max:6|gte:reviewer_min_assignable',
            'reviewer_required_count' => 'nullable|integer|min:1|max:6|gte:reviewer_min_assignable',

            // Approver Policy
            'approver_min_assignable' => 'required|integer|max:6|min:1',
            'approver_max_assignable' => 'nullable|integer|max:6|gte:approver_min_assignable',
            'approver_required_count' => 'nullable|integer|min:1|max:6|gte:approver_min_assignable',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'documentType.required' => 'Document type is required.',
            'reviewers.*.exists' => 'One or more selected reviewers do not exist.',
            'approvers.*.exists' => 'One or more selected approvers do not exist.',

            'reviewer_min_assignable.required' => 'Reviewer minimum assignable is required.',
            'reviewer_min_assignable.integer'  => 'Reviewer minimum assignable must be a valid number.',
            'reviewer_min_assignable.min'      => 'Reviewer minimum assignable must be at least 1.',
            'reviewer_min_assignable.max'      => 'Reviewer minimum assignable must be maximum of 6.',

            'reviewer_max_assignable.integer'  => 'Reviewer maximum assignable must be a valid number.',
            'reviewer_max_assignable.gte'      => 'Reviewer maximum assignable must be greater than or equal to the reviewer minimum assignable.',

            'reviewer_required_count.integer' => 'Reviewer required count must be a valid number.',
            'reviewer_required_count.min'      => 'Reviewer required count must be at least 1.',
            'reviewer_required_count.gte'     => 'Reviewer required count must be greater than or equal to the reviewer minimum assignable.',

            'approver_min_assignable.required' => 'Approver minimum assignable is required.',
            'approver_min_assignable.integer'  => 'Approver minimum assignable must be a valid number.',
            'approver_min_assignable.min'      => 'Approver minimum assignable must be at least 1.',
            'approver_min_assignable.max'      => 'Approver minimum assignable must be maximum of 6.',

            'approver_max_assignable.integer'  => 'Approver maximum assignable must be a valid number.',
            'approver_max_assignable.gte'      => 'Approver maximum assignable must be greater than or equal to the approver minimum assignable.',

            'approver_required_count.integer' => 'Approver required count must be a valid number.',
            'approver_required_count.min'      => 'Approver required count must be at least 1.',
            'approver_required_count.gte'     => 'Approver required count must be greater than or equal to the approver minimum assignable.',
        ];
    }
}
