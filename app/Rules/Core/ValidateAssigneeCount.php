<?php

namespace App\Rules\Core;

use App\Models\Core\Settings\ApprovalPolicy;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class ValidateAssigneeCount implements ValidationRule
{
    private array $requestInput;
    /**
     * The type of assignee (reviewer or approver)
     */
    private string $type;

    /**
     * The document type to validate against
     */
    private string $documentType;

    private $model;

    private $modelId;

    /**
     * Create a new rule instance.
     */
    public function __construct(string $type, string $documentType, $model = null, $modelId = null, $requestInput = [])
    {
        $this->type = $type;
        $this->documentType = $documentType;
        $this->model = $model;
        $this->modelId = $modelId;
        $this->requestInput = $requestInput;
    }

    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure(string): (\Illuminate\Translation\PotentiallyTranslatedString|string)  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $organization = auser()->organization;

        // Fetch the approval policy for this document type
        $policy = ApprovalPolicy::where('organization_id', $organization->id)
            ->where('type', $this->type)
            ->where('document_type', $this->documentType)
            ->first();

        // If no policy exists, skip validation
        if (!$policy) {
            return;
        }


        $assignedUserIds = 0;
        if ($this->model && $this->modelId) {
            $module = $this->model::where('code', $this->modelId)
                ->where('organization_id', $organization->id)
                ->with('assignees')
                ->firstOrFail();

            $assignedUserIds = $module->assignees
                ->where('type', $this->type)
                ->pluck('assignee_id')
                ->unique()
                ->count();

        }
        

        // Count the assignees
        $count = count((array) $value ?? []) + $assignedUserIds;

        // Skip validation if no assignees
        if ($count === 0) {
            return;
        }

        if ($this->requestInput && array_count_values($this->requestInput) > 0) {
            // Check minimum assignable
            if ($count < $this->requestInput['min_assignable']) {
                $fail("You must assign at least {$this->requestInput['min_assignable']} {$this->type}(s) according to the policy.");
            }

            // Check maximum assignable
            $max = $this->requestInput['max_assignable'];
            if (!is_null($max) && $max > 0 && $count > $max) {
            // if ($count > $this->requestInput['max_assignable']) {
                $fail("You cannot assign more than {$this->requestInput['max_assignable']} {$this->type}(s) according to the policy.");
            }
        } else {
            // Check minimum assignable
            if ($count < $policy->min_assignable) {
                $fail("You must assign at least {$policy->min_assignable} {$this->type}(s) according to the policy.");
            }

            // Check maximum assignable
            if ($policy->max_assignable && $count > $policy->max_assignable) {
                $fail("You cannot assign more than {$policy->max_assignable} {$this->type}(s) according to the policy.");
            }
        }
    }
}
