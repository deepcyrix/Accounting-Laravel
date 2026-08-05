<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\ReviewFormRequest;
use App\Models\Core\Assignee;
use App\Models\Core\Review;
use App\Policies\ProgressBillingInvoicePolicy;
use App\Policies\SalesInvoicePolicy;
use App\Policies\ServiceInvoicePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Notifications\DocumentReviewNotification;
use Illuminate\Support\Facades\Notification;
use App\Models\User;

class ReviewController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewFormRequest $request, $model, $cipher)
    {

        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $user = auser();
        $this->authorize('review', $model);

        DB::beginTransaction();

        try {
            $entry = new Review();

            $entry->organization_id = $organization->id;
            $entry->reviewer_id = $user->id;
            $entry->creator_id = $user->id;

            $entry->decision = $request->decision;
            $entry->description = $request->description;

            $entry->reviewed_at = now();

            $model->reviews()->save($entry);
            DB::commit();

            return redirect($request->headers->get('referer'))
                ->withSuccess("Review added");


        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error(
                "Error Creating Review {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );

            return redirect()
                ->back()
                ->withDanger('Something went wrong while adding the review. Please try again. If the issue continues, please contact your system administrator.');
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReviewFormRequest $request, $model, $cipher)
    {

    }

    private function getCategoryPolicy($category)
    {
        $policyMap = [
            'sales' => SalesInvoicePolicy::class,
            'service' => ServiceInvoicePolicy::class,
            'progress' => ProgressBillingInvoicePolicy::class,
        ];

        $policyClass = $policyMap[$category] ?? SalesInvoicePolicy::class;

        return $policyClass;
    }

    /**
     * Store assignee (reviewer/approver) for the specified type of process.
     */
    public function storeAssignee(ReviewFormRequest $request, $model, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->where('organization_id', $organization->id)
            ->firstOrFail();
        $user = auser();


        if ($request->decision == "reviewed" || $request->decision == "needs_revision") {


            if ($model instanceof \App\Models\Outflows\PaymentRequest && $request->decision == "reviewed") {
                $hasAnyAttachment = $model->paymentRequestItems->some(function ($item) {
                    return $item->attachments->count() > 0;
                });

                if (! $hasAnyAttachment && $model->type !== 'ca' && $model->type !== 'pca') {
                    return redirect()
                        ->route('portal.payment-requests.show', encrypt($model->code))
                        ->withDanger('At least one item must have an uploaded attachment.');
                }
            }

            /**
             * VALIDATION: Ensure current user is an assigned reviewer
             */
            $assignment = Assignee::query()
                ->where('assigneable_type', $modelClass)
                ->where('assigneable_id', $model->id)
                ->where('assignee_id', $user->id)
                ->when($request->decision == "reviewed", function ($query) {
                    $query->where('type', 'reviewer');
                })
                ->first();

            if (! $assignment) {
                throw ValidationException::withMessages([
                    'authorization' => 'You are not assigned to review this document.',
                ]);
            }
        }
        

        DB::beginTransaction();
        
        try {
            $entry = new Review();

            $entry->organization_id = $organization->id;
            $entry->reviewer_id = $user->id;
            $entry->creator_id = $user->id;

            $entry->decision = $request->decision;
            $entry->description = $request->description;

            $entry->reviewed_at = now();

            $model->reviews()->save($entry);
            if ($request->decision == "reviewed") {
                // Document Stamp of "Reviewed by {User}" can be implemented here
                $model->approvedReview();
                if ($model->allApprovedReviewer()) {
                    $model->advanceStatus("{$model->status_after_review}");
                }
            }
            // Trigger Notification
            handleReviewNotification($model, 'reviewing', $request->decision);
            DB::commit();
            
            return redirect($request->headers->get('referer'))
                ->withSuccess("Review added");


        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error(
                "Error Processing Review Assignee {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );

            return redirect()
                ->back()
                ->withDanger('Something went wrong while processing the review. Please try again. If the issue continues, please contact your system administrator.');
        }

    }
}
