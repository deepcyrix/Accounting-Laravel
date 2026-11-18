<?php

use App\Models\Activity;
use App\Models\Customer;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Organization;
use App\Models\Platform;
use App\Models\Project;
use App\Models\User;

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

    $this->reviewer = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->reviewer->organizations()->attach($organization->id);

    $this->approver = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->approver->organizations()->attach($organization->id);
});

function receiptAndOtherPayload($test, string $status, string $description): array
{
    return [
        'status' => $status,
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
        'activity_description' => [$description],
    ];
}

it('saves everything in one unified audit trail save for acknowledgement receipts', function () {
    $receipt = AcknowledgementReceipt::factory()->create([
        'organization_id' => $this->organization->id,
    ]);

    $response = $this->put(
        route('portal.backoffice.acknowledgement-receipts.audit-trail.update', encrypt($receipt->code)),
        receiptAndOtherPayload($this, 'Pending', 'updated')
    );

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Audit trail saved.');

    $receipt->unsetRelation('statusFlags');
    $receipt->unsetRelation('latestStatus');

    expect($receipt->currentStatus()?->name)->toBe('Pending')
        ->and($receipt->assignees()->count())->toBe(2)
        ->and(
            Activity::where('subject_type', AcknowledgementReceipt::class)
                ->where('subject_id', $receipt->id)
                ->where('description', 'updated')
                ->count()
        )->toBe(1);
});

it('saves everything in one unified audit trail save for other inflows', function () {
    $customer = Customer::factory()->create(['organization_id' => $this->organization->id]);
    $project = Project::factory()->create(['organization_id' => $this->organization->id]);

    // Create directly (no OtherInflowPeriod factory exists).
    $otherinflow = OtherInflowPeriod::create([
        'organization_id' => $this->organization->id,
        'customer_id' => $customer->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'OITEST'.uniqid(),
        'period' => 'monthly',
        'start_date' => now()->format('Y-m-d'),
        'end_date' => now()->addWeek()->format('Y-m-d'),
        'grand_total' => 100,
        'description' => 'Other inflow trail test',
        'notes' => 'Other inflow trail test',
    ]);

    $response = $this->put(
        route('portal.backoffice.other-inflows.audit-trail.update', encrypt($otherinflow->code)),
        receiptAndOtherPayload($this, 'Active', 'created')
    );

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Audit trail saved.');

    $otherinflow->unsetRelation('statusFlags');
    $otherinflow->unsetRelation('latestStatus');

    expect($otherinflow->currentStatus()?->name)->toBe('Active')
        ->and($otherinflow->assignees()->count())->toBe(2)
        ->and(
            Activity::where('subject_type', OtherInflowPeriod::class)
                ->where('subject_id', $otherinflow->id)
                ->where('description', 'created')
                ->count()
        )->toBe(1);
});

it('backoffice document data save creates no document activity trail entry for acknowledgement receipts', function () {
    $receipt = AcknowledgementReceipt::factory()->create([
        'organization_id' => $this->organization->id,
    ]);
    $receipt->statusFlags()->create(['name' => 'Draft', 'creator_id' => $this->user->id]);

    $project = Project::factory()->create(['organization_id' => $this->organization->id]);
    $before = Activity::where('subject_type', AcknowledgementReceipt::class)
        ->where('subject_id', $receipt->id)->count();

    $response = $this->patch(
        route('portal.backoffice.acknowledgement-receipts.update', encrypt($receipt->code)),
        [
            'received_from' => 'Updated Sender',
            'amount' => '123.45',
            'project_id' => $project->id,
            'type' => 'downpayment',
            'status' => 'Draft',
        ]
    );

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    expect(
        Activity::where('subject_type', AcknowledgementReceipt::class)
            ->where('subject_id', $receipt->id)->count()
    )->toBe($before)
        ->and($receipt->fresh()->amount)->toEqualWithDelta(123.45, 0.001);
});

it('backoffice document data save creates no document activity trail entries for other inflows', function () {
    $customer = Customer::factory()->create(['organization_id' => $this->organization->id]);
    $project = Project::factory()->create(['organization_id' => $this->organization->id]);

    $otherinflow = OtherInflowPeriod::create([
        'organization_id' => $this->organization->id,
        'customer_id' => $customer->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'OITEST'.uniqid(),
        'period' => 'onetime',
        'start_date' => now()->format('Y-m-d'),
        'end_date' => now()->addWeek()->format('Y-m-d'),
        'grand_total' => 100,
        'description' => 'Other inflow trail test',
        'notes' => 'Other inflow trail test',
    ]);
    $otherinflow->statusFlags()->create(['name' => 'Draft', 'creator_id' => $this->user->id]);

    $before = Activity::where('subject_type', OtherInflowPeriod::class)
        ->where('subject_id', $otherinflow->id)->count();

    $response = $this->patch(
        route('portal.backoffice.other-inflows.update', encrypt($otherinflow->code)),
        [
            'type' => 'onetime',
            'project_id' => $project->id,
            'customer_id' => $customer->id,
            'description' => 'Updated inflow',
            'status' => 'draft',
            'expected_date' => now()->format('Y-m-d'),
            'brk_lines' => json_encode([
                ['inflow_item' => 'Rental income', 'expected_amt' => 100],
            ]),
            'total_amt_breakdown_inp' => 100,
        ]
    );

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    expect(
        Activity::where('subject_type', OtherInflowPeriod::class)
            ->where('subject_id', $otherinflow->id)->count()
    )->toBe($before);
});
