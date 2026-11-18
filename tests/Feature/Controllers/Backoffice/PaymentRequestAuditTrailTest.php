<?php

use App\Models\Activity;
use App\Models\Organization;
use App\Models\Outflows\PaymentRequest;
use App\Models\Platform;
use App\Models\Project;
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
        'purpose' => 'Unified audit trail test',
        'request_date' => now()->format('Y-m-d'),
        'req_payment_date' => now()->format('Y-m-d'),
        'total_amt' => 100,
    ]);

    $this->reviewer = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->reviewer->organizations()->attach($organization->id);

    $this->approver = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->approver->organizations()->attach($organization->id);
});

function putUnifiedAuditTrail($test, array $data)
{
    return $test->put(
        route('portal.backoffice.payment-requests.audit-trail.update', encrypt($test->pr->code)),
        $data
    );
}

function unifiedAuditTrailPayload($test, array $overrides = [])
{
    return array_merge([
        'status' => 'For Review',
        'reviewer' => [$test->reviewer->id],
        'reviewer_notified_on' => [null],
        'reviewer_assignee_id' => [''],
        'approver' => [$test->approver->id],
        'approver_notified_on' => [null],
        'approver_assignee_id' => [''],
        'history_id' => [''],
        'history_reviewer' => [$test->reviewer->id],
        'history_reviewed_on' => [now()->format('Y-m-dTH:i')],
        'history_decision' => ['reviewed'],
        'history_description' => ['Reviewed once'],
        'signatory_id' => [''],
        'signatory_type' => ['preparer'],
        'signatory_user_id' => [$test->user->id],
        'signatory_date_approved' => [now()->format('Y-m-dTH:i')],
        'signatory_code' => [''],
        'activity_id' => [''],
        'activity_created_at' => [now()->format('Y-m-dTH:i')],
        'activity_causer_id' => [$test->user->id],
        'activity_description' => ['drafted'],
    ], $overrides);
}

it('saves status, assignees, reviews, activities and signatories in one unified audit trail save', function () {
    $response = putUnifiedAuditTrail($this, unifiedAuditTrailPayload($this));

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Audit trail saved.');

    $this->pr->unsetRelation('statusFlags');
    $this->pr->unsetRelation('latestStatus');

    expect($this->pr->currentStatus()?->name)->toBe('For Review')
        ->and($this->pr->assignees()->count())->toBe(2)
        ->and($this->pr->reviews()->where('decision', 'reviewed')->count())->toBe(1)
        ->and($this->pr->approvers()->where('type', 'preparer')->count())->toBe(1)
        ->and(
            Activity::where('subject_type', PaymentRequest::class)
                ->where('subject_id', $this->pr->id)
                ->where('description', 'drafted')
                ->count()
        )->toBe(1);
});

it('rejects conflicting reviewer and approver without saving anything else in the unified save', function () {
    $response = putUnifiedAuditTrail($this, unifiedAuditTrailPayload($this, [
        'approver' => [$this->reviewer->id],
    ]));

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect(session('error'))->toContain('The same user cannot be assigned as both Reviewer and Approver');

    expect($this->pr->assignees()->count())->toBe(0)
        ->and($this->pr->reviews()->count())->toBe(0)
        ->and($this->pr->approvers()->count())->toBe(1)
        ->and($this->pr->approvers()->where('type', 'approver')->count())->toBe(0)
        ->and(
            Activity::where('subject_type', PaymentRequest::class)
                ->where('subject_id', $this->pr->id)
                ->count()
        )->toBe(0)
        ->and($this->pr->statusFlags()->count())->toBe(0);
});
