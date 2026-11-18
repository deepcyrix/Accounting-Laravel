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
    $customer = Customer::factory()->create(['organization_id' => $organization->id]);
    $project = Project::factory()->create(['organization_id' => $organization->id]);

    $this->order = SalesOrder::create([
        'organization_id' => $organization->id,
        'customer_id' => $customer->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'category' => 'service',
        'date' => now()->format('Y-m-d'),
        'amount' => 100,
    ]);

    $this->reviewer = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->reviewer->organizations()->attach($organization->id);

    $this->approver = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->approver->organizations()->attach($organization->id);
});

it('saves everything in one unified audit trail save for job orders', function () {
    $response = $this->put(
        route('portal.backoffice.job-orders.audit-trail.update', encrypt($this->order->code)),
        [
            'status' => 'Sent to client',
            'reviewer' => [$this->reviewer->id],
            'reviewer_notified_on' => [null],
            'reviewer_assignee_id' => [''],
            'approver' => [$this->approver->id],
            'approver_notified_on' => [null],
            'approver_assignee_id' => [''],
            'history_id' => [''],
            'history_reviewer' => [$this->reviewer->id],
            'history_reviewed_on' => [now()->format('Y-m-dTH:i')],
            'history_decision' => ['reviewed'],
            'history_description' => ['Reviewed once'],
            'signatory_id' => [''],
            'signatory_type' => ['preparer'],
            'signatory_user_id' => [$this->user->id],
            'signatory_date_approved' => [now()->format('Y-m-dTH:i')],
            'signatory_code' => [''],
            'activity_id' => [''],
            'activity_created_at' => [now()->format('Y-m-dTH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['drafted'],
        ]
    );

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

it('backoffice index shows With invoice entries', function () {
    $this->order->statusFlags()->create(['name' => 'With invoice', 'creator_id' => $this->user->id]);

    $response = $this->get(route('portal.backoffice.job-orders.index'), ['X-Requested-With' => 'XMLHttpRequest']);

    $response->assertOk();
    $response->assertViewHas('orders', function ($orders) {
        return $orders->contains('id', $this->order->id);
    });
});

it('does not move status back from With invoice when a linked service billing exists', function () {
    $this->order->statusFlags()->create(['name' => 'With invoice', 'creator_id' => $this->user->id]);
    $invoiceCode = 'SB-TEST-'.uniqid();
    DB::table('invoices')->insert([
        'code' => $invoiceCode,
        'organization_id' => $this->organization->id,
        'customer_id' => $this->order->customer_id,
        'sales_order_id' => $this->order->id,
        'project_id' => $this->order->project_id,
        'creator_id' => $this->user->id,
        'inv_date' => now()->toDateString(),
        'due_date' => now()->toDateString(),
        'category' => 'service',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $response = $this->put(
        route('portal.backoffice.job-orders.audit-trail.update', encrypt($this->order->code)),
        [
            'status' => 'Draft',
            'activity_id' => [''],
            'activity_created_at' => [now()->format('Y-m-d\TH:i')],
            'activity_causer_id' => [$this->user->id],
            'activity_description' => ['commented'],
        ]
    );

    $response->assertRedirect();
    $response->assertSessionHas('danger', "Related service billing {$invoiceCode} should be deleted first before moving that status back.");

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
