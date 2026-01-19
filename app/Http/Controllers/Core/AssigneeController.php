<?php

namespace App\Http\Controllers\Core;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Core\Assignee;
use Illuminate\Validation\ValidationException;

class AssigneeController extends Controller
{
    public function assignReviewer(Request $request, $model, $cipher)
    {
        // Decrypt model and cipher to get the actual model instance
        // $request->validate([
        //     'approver_id'   => 'required|array|min:1',
        //     'approver_id.*' => 'exists:users,id',
        // ]);

        $modelClass = decrypt($model);
        $modelId    = decrypt($cipher);

        if (! class_exists($modelClass)) {
            throw ValidationException::withMessages([
                'model' => 'Invalid target model.',
            ]);
        }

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
        // Similar logic as assignReviewer but for approvers
        // Decrypt model and cipher to get the actual model instance
        // $request->validate([
        //     'approver_id'   => 'required|array|min:1',
        //     'approver_id.*' => 'exists:users,id',
        // ]);

        $modelClass = decrypt($model);
        $modelId    = decrypt($cipher);

        if (! class_exists($modelClass)) {
            throw ValidationException::withMessages([
                'model' => 'Invalid target model.',
            ]);
        }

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
}
