<?php

use App\Models\Activity;
use App\Models\Approvable;
use App\Models\Core\Assignee;
use App\Models\Organization;
use App\Models\Outflows\PaymentRequest;
use App\Models\Platform;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\User;
use App\Models\Vendor;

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

    $this->pr = PaymentRequest::create([
        'organization_id' => $organization->id,
        'payee_id' => $vendor->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'PRTEST'.uniqid(),
        'requestor' => 'Test Requestor',
        'type' => 're',
        'mop' => 'wt',
        'purpose' => 'Status move test',
        'request_date' => now()->format('Y-m-d'),
        'req_payment_date' => now()->format('Y-m-d'),
        'total_amt' => 100,
    ]);
});

function setPaymentRequestStatus($pr, string $status): void
{
    $pr->statusFlags()->save(StatusFlag::create([
        'name' => $status,
        'remarks' => null,
        'creator_id' => $pr->creator_id,
    ]));

    $pr->unsetRelation('latestStatus');
}

function addPaymentRequestTrailData($pr): void
{
    $reviewer = User::factory()->create(['active_organization_id' => $pr->organization_id]);
    $reviewer->organizations()->attach($pr->organization_id);
    $approver = User::factory()->create(['active_organization_id' => $pr->organization_id]);
    $approver->organizations()->attach($pr->organization_id);

    foreach ([['reviewer', $reviewer], ['approver', $approver]] as [$type, $assignee]) {
        Assignee::create([
            'assigneable_type' => PaymentRequest::class,
            'assigneable_id' => $pr->id,
            'assignee_id' => $assignee->id,
            'organization_id' => $pr->organization_id,
            'creator_id' => $pr->creator_id,
            'type' => $type,
            'assigned_date' => now(),
        ]);
    }

    $pr->reviews()->create([
        'reviewer_id' => $reviewer->id,
        'creator_id' => $pr->creator_id,
        'organization_id' => $pr->organization_id,
        'decision' => 'reviewed',
        'reviewed_at' => now(),
    ]);
    $pr->reviews()->create([
        'reviewer_id' => $approver->id,
        'creator_id' => $pr->creator_id,
        'organization_id' => $pr->organization_id,
        'decision' => 'approved',
        'reviewed_at' => now(),
    ]);

    $pr->approvers()->save(new Approvable([
        'type' => 'preparer',
        'creator_id' => $pr->creator_id,
        'organization_id' => $pr->organization_id,
        'date_approved' => now(),
    ]));
    $pr->approvers()->save(new Approvable([
        'type' => 'reviewer',
        'creator_id' => $reviewer->id,
        'organization_id' => $pr->organization_id,
        'date_approved' => now(),
    ]));
    $pr->approvers()->save(new Approvable([
        'type' => 'approver',
        'creator_id' => $approver->id,
        'organization_id' => $pr->organization_id,
        'date_approved' => now(),
    ]));

    tracelog($pr, 'drafted');
    tracelog($pr, 'saved for approval');
    tracelog($pr, 'marked reviewed');
    tracelog($pr, 'marked approved');
}

function trailCounts($pr): array
{
    return [
        'assignees' => $pr->assignees()->count(),
        'reviews' => $pr->reviews()->count(),
        'approvers' => $pr->approvers()->count(),
        'activities' => Activity::where('subject_type', PaymentRequest::class)
            ->where('subject_id', $pr->id)
            ->count(),
    ];
}

test('status can move forward and does not delete trail data', function () {
    setPaymentRequestStatus($this->pr, 'Draft');
    addPaymentRequestTrailData($this->pr);
    $before = trailCounts($this->pr);

    $response = $this->post(
        route('portal.backoffice.payment-requests.set-status', encrypt($this->pr->code)),
        ['status' => 'Closed']
    );

    $response->assertRedirect();
    $this->pr->unsetRelation('statusFlags');
    $this->pr->unsetRelation('latestStatus');

    expect($this->pr->currentStatus()?->name)->toBe('Closed')
        ->and(trailCounts($this->pr))->toBe($before);
});

test('status can move backward and does not delete trail data', function () {
    setPaymentRequestStatus($this->pr, 'Approved');
    addPaymentRequestTrailData($this->pr);
    $before = trailCounts($this->pr);

    $response = $this->post(
        route('portal.backoffice.payment-requests.set-status', encrypt($this->pr->code)),
        ['status' => 'Draft']
    );

    $response->assertRedirect();
    $this->pr->unsetRelation('statusFlags');
    $this->pr->unsetRelation('latestStatus');

    expect($this->pr->currentStatus()?->name)->toBe('Draft')
        ->and(trailCounts($this->pr))->toBe($before);
});
