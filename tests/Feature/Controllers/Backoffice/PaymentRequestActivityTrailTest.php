<?php

use App\Models\Activity;
use App\Models\Organization;
use App\Models\Outflows\PaymentRequest;
use App\Models\Platform;
use App\Models\Project;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Spatie\Permission\PermissionRegistrar;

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

    $app = app(PermissionRegistrar::class);
    $app->setPermissionsTeamId($organization->id);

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
        'purpose' => 'Activity trail test',
        'request_date' => now()->format('Y-m-d'),
        'req_payment_date' => now()->format('Y-m-d'),
        'total_amt' => 100,
    ]);
});

test('editing a manual approval activity regenerates the approval id for the actor', function () {
    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [''],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['marked approved'],
        ]
    )->assertRedirect();

    $activity = Activity::where('subject_type', PaymentRequest::class)
        ->where('subject_id', $this->pr->id)
        ->where('description', 'marked approved')
        ->firstOrFail();

    $oldApprovalId = $activity->properties['approval_id'];

    $newApprover = User::factory()->create([
        'type' => 'backoffice',
        'is_active' => true,
        'active_organization_id' => $this->organization->id,
    ]);
    $newApprover->organizations()->attach($this->organization->id);

    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [$activity->id],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$newApprover->id],
            'activity_description' => ['marked approved'],
        ]
    )->assertRedirect();

    $activity = Activity::findOrFail($activity->id);
    $stamps = $this->pr->approvers()->where('type', 'approver')->get();

    expect($activity->properties['approval_id'])->not->toBe($oldApprovalId)
        ->and($stamps->count())->toBe(1)
        ->and($stamps->first()->creator_id)->toBe($newApprover->id)
        ->and($activity->properties['approval_id'])->toBe($stamps->first()->code);
});

test('editing a manual approval activity regenerates the approval id when its date changes', function () {
    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [''],
            'activity_created_at' => ['2026-06-15T00:00'],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['marked approved'],
        ]
    )->assertRedirect();

    $activity = Activity::where('subject_type', PaymentRequest::class)
        ->where('subject_id', $this->pr->id)
        ->where('description', 'marked approved')
        ->firstOrFail();
    $oldApprovalId = $activity->properties['approval_id'];

    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [$activity->id],
            'activity_created_at' => ['2026-07-15T00:00'],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['marked approved'],
        ]
    )->assertRedirect();

    $activity = Activity::findOrFail($activity->id);
    $stamp = $this->pr->approvers()->where('type', 'approver')->firstOrFail();

    expect($activity->properties['approval_id'])->not->toBe($oldApprovalId)
        ->and(Carbon::parse($stamp->date_approved)->format('Y-m'))->toBe('2026-07')
        ->and($activity->properties['approval_id'])->toBe($stamp->code);
});

test('manual marked approved activity generates an approval stamp and approval id', function () {
    $response = $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [''],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['marked approved'],
        ]
    );

    $response->assertRedirect();

    $activity = Activity::where('subject_type', PaymentRequest::class)
        ->where('subject_id', $this->pr->id)
        ->where('description', 'marked approved')
        ->firstOrFail();

    $stamp = $this->pr->approvers()
        ->where('type', 'approver')
        ->where('creator_id', $this->user->id)
        ->first();

    expect($stamp)->not->toBeNull()
        ->and($activity->properties['approval_id'] ?? null)->toBe($stamp->code);
});

test('manual non-approval activity does not generate an approval id', function () {
    $response = $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [''],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['drafted'],
        ]
    );

    $response->assertRedirect();

    expect(
        Activity::where('subject_type', PaymentRequest::class)
            ->where('subject_id', $this->pr->id)
            ->where('description', 'drafted')
            ->firstOrFail()
            ->properties['approval_id'] ?? null
    )->toBeNull()
        ->and($this->pr->approvers()->where('type', 'approver')->count())->toBe(0);
});

test('editing a drafted activity to marked approved generates an approval id', function () {
    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [''],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['drafted'],
        ]
    )->assertRedirect();

    $activity = Activity::where('subject_type', PaymentRequest::class)
        ->where('subject_id', $this->pr->id)
        ->where('description', 'drafted')
        ->firstOrFail();

    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [$activity->id],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['marked approved'],
        ]
    )->assertRedirect();

    $activity = Activity::findOrFail($activity->id);

    expect($activity->properties['approval_id'] ?? null)->not->toBeNull()
        ->and($this->pr->approvers()->where('type', 'approver')->count())->toBe(1);
});

test('manual non-approval activity records log name and properties', function () {
    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [''],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['drafted'],
        ]
    )->assertRedirect();

    $activity = Activity::where('subject_type', PaymentRequest::class)
        ->where('subject_id', $this->pr->id)
        ->where('description', 'drafted')
        ->firstOrFail();

    expect($activity->log_name)->toBe('payment_requests')
        ->and($activity->properties['organization_id'])->toBe($this->organization->id)
        ->and($activity->properties['group'])->toBe('outflows')
        ->and($activity->properties['approval_id'] ?? null)->toBeNull();
});

test('legacy null log name and properties are healed when activity trail is saved', function () {
    $legacy = new Activity;
    $legacy->subject_type = PaymentRequest::class;
    $legacy->subject_id = $this->pr->id;
    $legacy->causer_type = User::class;
    $legacy->causer_id = $this->user->id;
    $legacy->description = 'drafted';
    $legacy->log_name = null;
    $legacy->properties = null;
    $legacy->created_at = now();
    $legacy->save();

    $this->put(
        route('portal.backoffice.payment-requests.activity-trail.update', encrypt($this->pr->code)),
        [
            'activity_id' => [$legacy->id],
            'activity_created_at' => [$legacy->created_at->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['drafted'],
        ]
    )->assertRedirect();

    $activity = Activity::findOrFail($legacy->id);

    expect($activity->log_name)->toBe('payment_requests')
        ->and($activity->properties['organization_id'])->toBe($this->organization->id)
        ->and($activity->properties['group'])->toBe('outflows');
});
