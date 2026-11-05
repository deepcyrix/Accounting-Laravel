<?php

use App\Models\Activity;
use App\Models\Approvable;
use App\Models\Core\Assignee;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Organization;
use App\Models\Platform;
use App\Models\StatusFlag;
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

    $customer = Customer::factory()->create(['organization_id' => $organization->id]);

    $this->invoice = Invoice::forceCreate([
        'organization_id' => $organization->id,
        'customer_id' => $customer->id,
        'creator_id' => $this->user->id,
        'inv_date' => now()->format('Y-m-d'),
        'due_date' => now()->addWeek()->format('Y-m-d'),
        'category' => 'sales',
        'remarks' => 'Status move test',
    ]);
});

function setSalesInvoiceStatus($invoice, string $status): void
{
    $invoice->statusFlags()->save(StatusFlag::create([
        'name' => $status,
        'remarks' => null,
        'creator_id' => $invoice->creator_id,
    ]));

    $invoice->unsetRelation('latestStatus');
}

function addSalesInvoiceTrailData($invoice): void
{
    $reviewer = User::factory()->create(['active_organization_id' => $invoice->organization_id]);
    $reviewer->organizations()->attach($invoice->organization_id);
    $approver = User::factory()->create(['active_organization_id' => $invoice->organization_id]);
    $approver->organizations()->attach($invoice->organization_id);

    foreach ([['reviewer', $reviewer], ['approver', $approver]] as [$type, $assignee]) {
        Assignee::create([
            'assigneable_type' => Invoice::class,
            'assigneable_id' => $invoice->id,
            'assignee_id' => $assignee->id,
            'organization_id' => $invoice->organization_id,
            'creator_id' => $invoice->creator_id,
            'type' => $type,
            'assigned_date' => now(),
        ]);
    }

    $invoice->reviews()->create([
        'reviewer_id' => $reviewer->id,
        'creator_id' => $invoice->creator_id,
        'organization_id' => $invoice->organization_id,
        'decision' => 'reviewed',
        'reviewed_at' => now(),
    ]);
    $invoice->reviews()->create([
        'reviewer_id' => $approver->id,
        'creator_id' => $invoice->creator_id,
        'organization_id' => $invoice->organization_id,
        'decision' => 'approved',
        'reviewed_at' => now(),
    ]);

    $invoice->approvers()->save(new Approvable([
        'type' => 'preparer',
        'creator_id' => $invoice->creator_id,
        'organization_id' => $invoice->organization_id,
        'date_approved' => now(),
    ]));
    $invoice->approvers()->save(new Approvable([
        'type' => 'reviewer',
        'creator_id' => $reviewer->id,
        'organization_id' => $invoice->organization_id,
        'date_approved' => now(),
    ]));
    $invoice->approvers()->save(new Approvable([
        'type' => 'approver',
        'creator_id' => $approver->id,
        'organization_id' => $invoice->organization_id,
        'date_approved' => now(),
    ]));

    tracelog($invoice, 'draft created');
    tracelog($invoice, 'updated for review');
    tracelog($invoice, 'marked reviewed');
    tracelog($invoice, 'marked approved');
}

function salesInvoiceTrailCounts($invoice): array
{
    return [
        'assignees' => $invoice->assignees()->count(),
        'reviews' => $invoice->reviews()->count(),
        'approvers' => $invoice->approvers()->count(),
        'activities' => Activity::where('subject_type', Invoice::class)
            ->where('subject_id', $invoice->id)
            ->count(),
    ];
}

test('status can move forward and does not delete trail data', function () {
    setSalesInvoiceStatus($this->invoice, 'Draft');
    addSalesInvoiceTrailData($this->invoice);
    $before = salesInvoiceTrailCounts($this->invoice);

    $response = $this->post(
        route('portal.backoffice.sales-invoices.set-status', encrypt($this->invoice->code)),
        ['status' => 'Sent to client']
    );

    $response->assertRedirect();
    $this->invoice->unsetRelation('statusFlags');
    $this->invoice->unsetRelation('latestStatus');

    expect($this->invoice->currentStatus()?->name)->toBe('Sent to client')
        ->and(salesInvoiceTrailCounts($this->invoice))->toBe($before);
});

test('status can move backward and does not delete trail data', function () {
    setSalesInvoiceStatus($this->invoice, 'Sent to client');
    addSalesInvoiceTrailData($this->invoice);
    $before = salesInvoiceTrailCounts($this->invoice);

    $response = $this->post(
        route('portal.backoffice.sales-invoices.set-status', encrypt($this->invoice->code)),
        ['status' => 'Draft']
    );

    $response->assertRedirect();
    $this->invoice->unsetRelation('statusFlags');
    $this->invoice->unsetRelation('latestStatus');

    expect($this->invoice->currentStatus()?->name)->toBe('Draft')
        ->and(salesInvoiceTrailCounts($this->invoice))->toBe($before);
});
