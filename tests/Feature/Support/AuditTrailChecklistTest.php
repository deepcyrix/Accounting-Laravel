<?php

use App\Models\Approvable;
use App\Models\Core\Assignee;
use App\Models\Core\Settings\ApprovalPolicy;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Organization;
use App\Models\Outflows\PaymentRequest;
use App\Models\Platform;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\User;
use App\Models\Vendor;
use App\Support\AuditTrailChecklist;

beforeEach(function () {
    config(['database.default' => 'mysql']);

    $platform = Platform::where('alias', 'maxima')->first()
        ?? Platform::factory()->create(['alias' => 'maxima']);

    $organization = Organization::factory()->create();
    $organization->platforms()->syncWithoutDetaching([$platform->id]);

    $this->organization = $organization;

    $this->user = User::factory()->create([
        'type' => 'backoffice',
        'is_active' => true,
        'active_organization_id' => $organization->id,
    ]);
    $this->user->organizations()->attach($organization->id);
    $this->actingAs($this->user);

    $vendor = Vendor::factory()->create(['organization_id' => $organization->id]);
    $project = Project::factory()->create(['organization_id' => $organization->id]);
    $customer = Customer::factory()->create(['organization_id' => $organization->id]);

    $this->pr = PaymentRequest::create([
        'organization_id' => $organization->id,
        'payee_id' => $vendor->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'PRTEST'.uniqid(),
        'requestor' => 'Test Requestor',
        'type' => 're',
        'mop' => 'wt',
        'purpose' => 'Checklist test',
        'request_date' => now()->format('Y-m-d'),
        'req_payment_date' => now()->format('Y-m-d'),
        'total_amt' => 100,
    ]);

    $this->invoice = Invoice::forceCreate([
        'organization_id' => $organization->id,
        'customer_id' => $customer->id,
        'creator_id' => $this->user->id,
        'inv_date' => now()->format('Y-m-d'),
        'due_date' => now()->addWeek()->format('Y-m-d'),
        'category' => 'sales',
        'remarks' => 'Checklist test',
    ]);
});

function setStatus($pr, string $status): void
{
    $pr->statusFlags()->save(StatusFlag::create([
        'name' => $status,
        'remarks' => null,
        'creator_id' => $pr->creator_id,
    ]));

    $pr->unsetRelation('statusFlags');
    $pr->unsetRelation('latestStatus');
}

function logActivity($model, string $description): void
{
    tracelog($model, $description);
}

function addAssignee($pr, string $type): void
{
    $user = User::factory()->create([
        'active_organization_id' => $pr->organization_id,
    ]);
    $user->organizations()->attach($pr->organization_id);

    Assignee::create([
        'assigneable_type' => get_class($pr),
        'assigneable_id' => $pr->id,
        'assignee_id' => $user->id,
        'organization_id' => $pr->organization_id,
        'creator_id' => $pr->creator_id,
        'type' => $type,
        'assigned_date' => now(),
    ]);
}

function addReview($pr, string $decision): void
{
    $pr->reviews()->create([
        'reviewer_id' => $pr->creator_id,
        'creator_id' => $pr->creator_id,
        'organization_id' => $pr->organization_id,
        'decision' => $decision,
        'reviewed_at' => now(),
    ]);
}

function addSignature($pr, string $type): void
{
    $pr->approvers()->save(new Approvable([
        'type' => $type,
        'creator_id' => $pr->creator_id,
        'organization_id' => $pr->organization_id,
        'date_approved' => now(),
    ]));
}

function checklistMap(array $items): array
{
    return collect($items)
        ->mapWithKeys(fn ($item) => [$item['label'] => $item['checked']])
        ->all();
}

test('draft checklist requires drafted activity and prepared signature only', function () {
    setStatus($this->pr, 'Draft');
    logActivity($this->pr, 'drafted');
    addSignature($this->pr, 'preparer');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect($checklist['status'])->toBe('Draft')
        ->and(checklistMap($checklist['review']))->toBe([
            'Reviewer assigned' => false,
            'Approver assigned' => false,
            'Reviewed decision by reviewer' => false,
            'Approved decision by approver' => false,
        ])
        ->and(checklistMap($checklist['activity']))->toBe(['draft created' => true])
        ->and(checklistMap($checklist['signatory']))->toBe(['Prepared by' => true, 'Reviewed by' => false, 'Approved by' => false]);
});

test('draft checklist leaves missing entries unchecked', function () {
    setStatus($this->pr, 'Draft');
    $this->pr->approvers()->delete();

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['activity']))->toBe(['Drafted' => false])
        ->and(checklistMap($checklist['signatory']))->toBe(['Prepared by' => false, 'Reviewed by' => false, 'Approved by' => false]);
});

test('for review checklist requires assignees, saved for approval activity and prepared signature', function () {
    setStatus($this->pr, 'For Review');
    logActivity($this->pr, 'drafted');
    logActivity($this->pr, 'saved for approval');
    addAssignee($this->pr, 'reviewer');
    addAssignee($this->pr, 'approver');
    addSignature($this->pr, 'preparer');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['review']))->toBe([
        'Reviewer assigned' => true,
        'Approver assigned' => true,
        'Reviewed decision by reviewer' => false,
        'Approved decision by approver' => false,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe(['Prepared by' => true, 'Reviewed by' => false, 'Approved by' => false]);
});

test('for approval checklist requires a reviewed decision and reviewed signature', function () {
    setStatus($this->pr, 'For Approval');
    logActivity($this->pr, 'drafted');
    logActivity($this->pr, 'saved for approval');
    logActivity($this->pr, 'marked reviewed');
    addAssignee($this->pr, 'reviewer');
    addAssignee($this->pr, 'approver');
    addReview($this->pr, 'reviewed');
    addSignature($this->pr, 'preparer');
    addSignature($this->pr, 'reviewer');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['review']))->toBe([
        'Reviewer assigned' => true,
        'Approver assigned' => true,
        'Reviewed decision by reviewer' => true,
        'Approved decision by approver' => false,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
            'Marked reviewed' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe([
            'Prepared by' => true,
            'Reviewed by' => true,
            'Approved by' => false,
        ]);
});

test('approved checklist requires an approved decision and approved signature', function () {
    setStatus($this->pr, 'Approved');
    logActivity($this->pr, 'drafted');
    logActivity($this->pr, 'saved for approval');
    logActivity($this->pr, 'marked reviewed');
    logActivity($this->pr, 'marked approved');
    addAssignee($this->pr, 'reviewer');
    addAssignee($this->pr, 'approver');
    addReview($this->pr, 'reviewed');
    addReview($this->pr, 'approved');
    addSignature($this->pr, 'preparer');
    addSignature($this->pr, 'reviewer');
    addSignature($this->pr, 'approver');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['review']))->toBe([
        'Reviewer assigned' => true,
        'Approver assigned' => true,
        'Reviewed decision by reviewer' => true,
        'Approved decision by approver' => true,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
            'Marked reviewed' => true,
            'Marked approved' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe([
            'Prepared by' => true,
            'Reviewed by' => true,
            'Approved by' => true,
        ]);
});

test('closed checklist additionally requires closed activity', function () {
    setStatus($this->pr, 'Closed');
    logActivity($this->pr, 'drafted');
    logActivity($this->pr, 'saved for approval');
    logActivity($this->pr, 'marked reviewed');
    logActivity($this->pr, 'marked approved');
    logActivity($this->pr, 'closed');
    addAssignee($this->pr, 'reviewer');
    addAssignee($this->pr, 'approver');
    addReview($this->pr, 'reviewed');
    addReview($this->pr, 'approved');
    addSignature($this->pr, 'preparer');
    addSignature($this->pr, 'reviewer');
    addSignature($this->pr, 'approver');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['activity']))->toBe([
        'Drafted' => true,
        'Save for approval' => true,
        'Marked reviewed' => true,
        'Marked approved' => true,
        'Closed' => true,
    ]);
});

test('activity matching is tolerant of case and common wording', function () {
    setStatus($this->pr, 'Closed');
    logActivity($this->pr, '  SAVED FOR APPROVAL  ');
    logActivity($this->pr, 'Reviewed');
    logActivity($this->pr, 'Approved');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['activity']))->toMatchArray([
        'Save for approval' => true,
        'Marked reviewed' => true,
        'Marked approved' => true,
    ]);
});

function disableApprovalPolicy($organization, string $documentType = 'payment-requests'): void
{
    ApprovalPolicy::create([
        'organization_id' => $organization->id,
        'document_type' => $documentType,
        'is_enabled' => false,
    ]);
}

test('approval policy disabled skips review requirements for for approval status', function () {
    disableApprovalPolicy($this->organization);
    setStatus($this->pr, 'For Approval');
    logActivity($this->pr, 'drafted');
    logActivity($this->pr, 'saved for approval');
    addSignature($this->pr, 'preparer');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['review']))->toBe(['Approved decision by approver' => false])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe(['Prepared by' => true, 'Approved by' => false]);
});

test('approval policy disabled requires approval but not reviewed for approved status', function () {
    disableApprovalPolicy($this->organization);
    setStatus($this->pr, 'Approved');
    logActivity($this->pr, 'drafted');
    logActivity($this->pr, 'saved for approval');
    logActivity($this->pr, 'marked approved');
    addReview($this->pr, 'approved');
    addSignature($this->pr, 'preparer');
    addSignature($this->pr, 'approver');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['review']))->toBe([
        'Approved decision by approver' => true,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
            'Marked approved' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe([
            'Prepared by' => true,
            'Approved by' => true,
        ]);
});

test('approval policy disabled still checks closed activity', function () {
    disableApprovalPolicy($this->organization);
    setStatus($this->pr, 'Closed');
    logActivity($this->pr, 'drafted');
    logActivity($this->pr, 'saved for approval');
    logActivity($this->pr, 'marked approved');
    logActivity($this->pr, 'closed');
    addReview($this->pr, 'approved');
    addSignature($this->pr, 'preparer');
    addSignature($this->pr, 'approver');

    $checklist = AuditTrailChecklist::for($this->pr);

    expect(checklistMap($checklist['activity']))->toBe([
        'Drafted' => true,
        'Save for approval' => true,
        'Marked approved' => true,
        'Closed' => true,
    ]);
});

test('sales invoice draft checklist requires drafted activity and prepared signature', function () {
    setStatus($this->invoice, 'Draft');
    logActivity($this->invoice, 'draft created');
    addSignature($this->invoice, 'preparer');

    $checklist = AuditTrailChecklist::for($this->invoice);

    expect($checklist['status'])->toBe('Draft')
        ->and(checklistMap($checklist['review']))->toBe([
            'Reviewer assigned' => false,
            'Approver assigned' => false,
            'Reviewed decision by reviewer' => false,
            'Approved decision by approver' => false,
        ])
        ->and(checklistMap($checklist['activity']))->toBe(['draft created' => true])
        ->and(checklistMap($checklist['signatory']))->toBe(['Prepared by' => true, 'Reviewed by' => false, 'Approved by' => false]);
});

test('sales invoice for review checklist requires assignees and submission activity', function () {
    setStatus($this->invoice, 'For Review');
    logActivity($this->invoice, 'draft created');
    logActivity($this->invoice, 'updated for review');
    addAssignee($this->invoice, 'reviewer');
    addAssignee($this->invoice, 'approver');
    addSignature($this->invoice, 'preparer');

    $checklist = AuditTrailChecklist::for($this->invoice);

    expect(checklistMap($checklist['review']))->toBe([
        'Reviewer assigned' => true,
        'Approver assigned' => true,
        'Reviewed decision by reviewer' => false,
        'Approved decision by approver' => false,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe(['Prepared by' => true, 'Reviewed by' => false, 'Approved by' => false]);
});

test('sales invoice for approval checklist requires reviewed decision', function () {
    setStatus($this->invoice, 'For Approval');
    logActivity($this->invoice, 'draft created');
    logActivity($this->invoice, 'updated for review');
    logActivity($this->invoice, 'marked reviewed');
    addAssignee($this->invoice, 'reviewer');
    addAssignee($this->invoice, 'approver');
    addReview($this->invoice, 'reviewed');
    addSignature($this->invoice, 'preparer');
    addSignature($this->invoice, 'reviewer');

    $checklist = AuditTrailChecklist::for($this->invoice);

    expect(checklistMap($checklist['review']))->toBe([
        'Reviewer assigned' => true,
        'Approver assigned' => true,
        'Reviewed decision by reviewer' => true,
        'Approved decision by approver' => false,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
            'Marked reviewed' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe([
            'Prepared by' => true,
            'Reviewed by' => true,
            'Approved by' => false,
        ]);
});

test('sales invoice approved checklist requires approved decision', function () {
    setStatus($this->invoice, 'Approved');
    logActivity($this->invoice, 'draft created');
    logActivity($this->invoice, 'updated for review');
    logActivity($this->invoice, 'marked reviewed');
    logActivity($this->invoice, 'marked approved');
    addAssignee($this->invoice, 'reviewer');
    addAssignee($this->invoice, 'approver');
    addReview($this->invoice, 'reviewed');
    addReview($this->invoice, 'approved');
    addSignature($this->invoice, 'preparer');
    addSignature($this->invoice, 'reviewer');
    addSignature($this->invoice, 'approver');

    $checklist = AuditTrailChecklist::for($this->invoice);

    expect(checklistMap($checklist['review']))->toBe([
        'Reviewer assigned' => true,
        'Approver assigned' => true,
        'Reviewed decision by reviewer' => true,
        'Approved decision by approver' => true,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
            'Marked reviewed' => true,
            'Marked approved' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe([
            'Prepared by' => true,
            'Reviewed by' => true,
            'Approved by' => true,
        ]);
});

test('sales invoice sent to client checklist requires sent to client activity', function () {
    setStatus($this->invoice, 'Sent to client');
    logActivity($this->invoice, 'draft created');
    logActivity($this->invoice, 'updated for review');
    logActivity($this->invoice, 'marked reviewed');
    logActivity($this->invoice, 'marked approved');
    logActivity($this->invoice, 'sent to client for review');
    addAssignee($this->invoice, 'reviewer');
    addAssignee($this->invoice, 'approver');
    addReview($this->invoice, 'reviewed');
    addReview($this->invoice, 'approved');
    addSignature($this->invoice, 'preparer');
    addSignature($this->invoice, 'reviewer');
    addSignature($this->invoice, 'approver');

    $checklist = AuditTrailChecklist::for($this->invoice);

    expect(checklistMap($checklist['activity']))->toBe([
        'Drafted' => true,
        'Save for approval' => true,
        'Marked reviewed' => true,
        'Marked approved' => true,
        'Sent to client' => true,
    ]);
});

test('sales invoice approval policy disabled skips review requirements', function () {
    disableApprovalPolicy($this->organization, 'sales-invoices');
    setStatus($this->invoice, 'Approved');
    logActivity($this->invoice, 'draft created');
    logActivity($this->invoice, 'updated for approval');
    logActivity($this->invoice, 'marked approved');
    addReview($this->invoice, 'approved');
    addSignature($this->invoice, 'preparer');
    addSignature($this->invoice, 'approver');

    $checklist = AuditTrailChecklist::for($this->invoice);

    expect(checklistMap($checklist['review']))->toBe([
        'Approved decision by approver' => true,
    ])
        ->and(checklistMap($checklist['activity']))->toBe([
            'Drafted' => true,
            'Save for approval' => true,
            'Marked approved' => true,
        ])
        ->and(checklistMap($checklist['signatory']))->toBe([
            'Prepared by' => true,
            'Approved by' => true,
        ]);
});
