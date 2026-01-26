<?php

namespace App\Http\Controllers\Core;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Core\Assignee;
use App\Rules\Core\ValidateAssigneeCount;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AssigneeController extends Controller
{

    protected function moduleName($modelClass): string
    {
        return Str::kebab(
            Str::plural(class_basename($modelClass))
        );
    }

    public function assignReviewer(Request $request, $model, $cipher)
    {
        $modelClass = decrypt($model);
        $modelId    = decrypt($cipher);

        if (! class_exists($modelClass)) {
            throw ValidationException::withMessages([
                'model' => 'Invalid target model.',
            ]);
        }

        $request->validate([
            'reviewers' => [
                'nullable',
                'array',
                new ValidateAssigneeCount(
                    type: 'reviewer', 
                    documentType: $this->moduleName($modelClass),
                    model: $modelClass,
                    modelId: $modelId
                ),
            ],
            'reviewers.*' => 'integer|exists:mysql2.users,id',
        ]);

        $document = $modelClass::where('code', $modelId)->firstOrFail();

        // Attach the selected reviewers to the model
        foreach ($request->reviewers as $userId) {

            // Prevent duplicate assignment
            $exists = Assignee::where('assigneable_type', $modelClass)
                ->where('assigneable_id', $document->id)
                ->where('assignee_id', $userId)
                ->where('type', 'reviewer')
                ->exists();

            if ($exists) {
                continue;
            }
            $assignee = new Assignee();
            $assignee->organization_id = $document->organization_id ?? auser()->organization_id;
            $assignee->assignee_id = $userId;
            $assignee->creator_id = auser()->id;
            $assignee->assigned_date = now();
            $assignee->type = 'reviewer';
            $document->assignees()->save($assignee);

            // tracelog($document, "Assigned reviewer (User ID: {$userId}) to ".class_basename($modelClass)." (ID: {$document->id})");

            // Notify assigned reviewers
        }

        // Return logic to previous page with success message
        return redirect()
            ->to($request->input('previous_url', url()->previous()))
            ->with('success', 'Reviewer(s) successfully assigned.');
    }

    public function assignApprover(Request $request, $model, $cipher)
    {
        $modelClass = decrypt($model);
        $modelId    = decrypt($cipher);

        if (! class_exists($modelClass)) {
            throw ValidationException::withMessages([
                'model' => 'Invalid target model.',
            ]);
        }

        $request->validate([
            'approvers' => [
                'nullable',
                'array',
                new ValidateAssigneeCount(
                    type: 'approver', 
                    documentType: $this->moduleName($modelClass),
                    model: $modelClass,
                    modelId: $modelId
                ),
            ],
            'approvers.*' => 'integer|exists:mysql2.users,id',
        ]);

        $document = $modelClass::where('code', $modelId)->firstOrFail();

        // Attach the selected approvers to the model
        foreach ($request->approvers as $userId) {

            // Prevent duplicate assignment
            $exists = Assignee::where('assigneable_type', $modelClass)
                ->where('assigneable_id', $document->id)
                ->where('assignee_id', $userId)
                ->where('type', 'approver')
                ->exists();

            if ($exists) {
                continue;
            }
            $assignee = new Assignee();
            $assignee->organization_id = $document->organization_id ?? auser()->organization_id;
            $assignee->assignee_id = $userId;
            $assignee->creator_id = auser()->id;
            $assignee->assigned_date = now();
            $assignee->type = 'approver';
            $document->assignees()->save($assignee);

            // tracelog($document, "Assigned approver (User ID: {$userId}) to ".class_basename($modelClass)." (ID: {$document->id})");

            // Notify assigned approvers
        }

        // Return logic to previous page with success message
        return redirect()
            ->to($request->input('previous_url', url()->previous()))
            ->with('success', 'Approver(s) successfully assigned.');
    }

    public function removeAssignee(Request $request, $assignee_id)
    {
        $assignee = Assignee::query()
            ->where('id', $assignee_id)
            ->firstOrFail();

        if ($assignee->latestReview) {
            throw ValidationException::withMessages([
                'assignee' => 'Removal is not allowed because this user has already reviewed or approved the document.',
            ]);
        }

        // Optional: keep reference for logging
        $assigneable = $assignee->assigneable;
        tracelog(
            $assigneable,
            "Removed {$assignee->type}: {$assignee->assignee->full_name}"
        );

        $assignee->delete();

        return redirect()
            ->to($request->input('previous_url', url()->previous()))
            ->with('success', "User successfully removed.");
    }
}
