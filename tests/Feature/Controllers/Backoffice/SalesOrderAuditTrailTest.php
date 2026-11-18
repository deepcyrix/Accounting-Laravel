<?php

use App\Models\Activity;
use App\Models\Customer;
use App\Models\Inflows\SalesOrder;
use App\Models\Organization;
use App\Models\Platform;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;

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

    // Bypass the factory: its afterCreating hook uploads via SFTP.
    // Create the order directly (mirrors the PaymentRequest backoffice tests).
    $customer = Customer::factory()->create(['organization_id' => $organization->id]);
    $project = Project::factory()->create(['organization_id' => $organization->id]);

    $this->order = SalesOrder::create([
        'organization_id' => $organization->id,
        'customer_id' => $customer->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'SOTEST'.uniqid(),
        'category' => 'sales',
        'date' => now()->format('Y-m-d'),
        'amount' => 100,
    ]);

    $this->reviewer = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->reviewer->organizations()->attach($organization->id);

    $this->approver = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->approver->organizations()->attach($organization->id);
});

function putUnifiedSalesOrderAuditTrail($test, array $data)
{
    return $test->put(
        route('portal.backoffice.sales-orders.audit-trail.update', encrypt($test->order->code)),
        $data
    );
}

function unifiedSalesOrderAuditTrailPayload($test, array $overrides = [])
{
    return array_merge([
        'status' => 'Sent to client',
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

it('saves status, assignees, reviews, activities and signatories in one unified sales order save', function () {
    $response = putUnifiedSalesOrderAuditTrail($this, unifiedSalesOrderAuditTrailPayload($this));

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Audit trail saved.');

    $this->order->unsetRelation('statusFlags');
    $this->order->unsetRelation('latestStatus');

    expect($this->order->currentStatus()?->name)->toBe('Sent to client')
        ->and($this->order->assignees()->count())->toBe(2)
        ->and($this->order->reviews()->where('decision', 'reviewed')->count())->toBe(1)
        ->and($this->order->approvers()->where('type', 'preparer')->count())->toBe(1)
        ->and(
            Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $this->order->id)
                ->where('description', 'drafted')
                ->count()
        )->toBe(1);
});

it('rejects conflicting reviewer and approver without saving anything else in the unified sales order save', function () {
    $statusFlagsBefore = $this->order->statusFlags()->count();

    $response = putUnifiedSalesOrderAuditTrail($this, unifiedSalesOrderAuditTrailPayload($this, [
        'approver' => [$this->reviewer->id],
    ]));

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect(session('error'))->toContain('The same user cannot be assigned as both Reviewer and Approver');

    expect($this->order->assignees()->count())->toBe(0)
        ->and($this->order->reviews()->count())->toBe(0)
        ->and($this->order->approvers()->where('type', 'approver')->count())->toBe(0)
        ->and(
            Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $this->order->id)
                ->count()
        )->toBe(0)
        ->and($this->order->statusFlags()->count())->toBe($statusFlagsBefore);
});

it('unified sales order save records log name and properties for manual activity', function () {
    putUnifiedSalesOrderAuditTrail($this, unifiedSalesOrderAuditTrailPayload($this))->assertRedirect();

    $activity = Activity::where('subject_type', SalesOrder::class)
        ->where('subject_id', $this->order->id)
        ->where('description', 'drafted')
        ->firstOrFail();

    expect($activity->log_name)->toBe('sales_orders')
        ->and($activity->properties['organization_id'])->toBe($this->organization->id)
        ->and($activity->properties['group'])->toBe('inflows')
        ->and($activity->properties['approval_id'] ?? null)->toBeNull();
});

it('hidden review and signatory trails are preserved when only status and activity are saved', function () {
    putUnifiedSalesOrderAuditTrail($this, unifiedSalesOrderAuditTrailPayload($this))->assertRedirect();

    expect($this->order->assignees()->count())->toBe(2)
        ->and($this->order->reviews()->count())->toBe(1)
        ->and($this->order->approvers()->count())->toBe(1);

    // The hidden sections post nothing: no reviewer/approver/history/
    // signatory keys at all. That save may change status and activity,
    // but must leave the hidden trails untouched.
    $response = putUnifiedSalesOrderAuditTrail($this, [
        'status' => 'Approved by client',
        'activity_id' => [''],
        'activity_created_at' => [now()->format('Y-m-dTH:i')],
        'activity_causer_id' => [$this->user->id],
        'activity_description' => ['commented'],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Audit trail saved.');

    $this->order->unsetRelation('statusFlags');
    $this->order->unsetRelation('latestStatus');

    expect($this->order->currentStatus()?->name)->toBe('Approved by client')
        ->and($this->order->assignees()->count())->toBe(2)
        ->and($this->order->reviews()->count())->toBe(1)
        ->and($this->order->approvers()->count())->toBe(1)
        ->and(
            Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $this->order->id)
                ->where('description', 'commented')
                ->count()
        )->toBe(1);
});

it('backoffice index shows With invoice entries', function () {
    $this->order->statusFlags()->create(['name' => 'With invoice', 'creator_id' => $this->user->id]);

    $response = $this->get(route('portal.backoffice.sales-orders.index'), ['X-Requested-With' => 'XMLHttpRequest']);

    $response->assertOk();
    $response->assertViewHas('orders', function ($orders) {
        return $orders->contains('code', $this->order->code);
    });
});

it('does not move status back from With invoice when a linked sales invoice exists', function () {
    $this->order->statusFlags()->create(['name' => 'With invoice', 'creator_id' => $this->user->id]);
    $invoiceCode = 'SLI-TEST-'.uniqid();
    DB::table('invoices')->insert([
        'code' => $invoiceCode,
        'organization_id' => $this->organization->id,
        'customer_id' => $this->order->customer_id,
        'sales_order_id' => $this->order->id,
        'project_id' => $this->order->project_id,
        'creator_id' => $this->user->id,
        'inv_date' => now()->toDateString(),
        'due_date' => now()->toDateString(),
        'category' => 'sales',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $response = putUnifiedSalesOrderAuditTrail($this, [
        'status' => 'Approved by client',
        'activity_id' => [''],
        'activity_created_at' => [now()->format('Y-m-d\TH:i')],
        'activity_causer_id' => [$this->user->id],
        'activity_description' => ['commented'],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('danger', "Related sales invoice {$invoiceCode} should be deleted first before moving that status back.");

    $this->order->unsetRelation('statusFlags');
    $this->order->unsetRelation('latestStatus');
    $this->order->unsetRelation('invoice');

    expect($this->order->currentStatus()?->name)->toBe('With invoice')
        ->and(
            Activity::where('subject_type', SalesOrder::class)
                ->where('subject_id', $this->order->id)
                ->where('description', 'commented')
                ->count()
        )->toBe(1);
});
