<?php

use App\Models\Activity;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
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

    $customer = Customer::factory()->create(['organization_id' => $organization->id]);
    $project = Project::factory()->create(['organization_id' => $organization->id]);

    $this->customer = $customer;
    $this->project = $project;

    $this->reviewer = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->reviewer->organizations()->attach($organization->id);

    $this->approver = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->approver->organizations()->attach($organization->id);
});

function makeInvoice($test, string $category): Invoice
{
    // Bypass the invoice factory: its afterCreating hook uploads via SFTP.
    // Create directly (mirrors the PaymentRequest/SalesOrder backoffice tests).
    return Invoice::forceCreate([
        'organization_id' => $test->organization->id,
        'customer_id' => $test->customer->id,
        'project_id' => $test->project->id,
        'creator_id' => $test->user->id,
        'category' => $category,
        'inv_date' => now()->format('Y-m-d'),
        'due_date' => now()->addWeek()->format('Y-m-d'),
        'total' => 100,
    ]);
}

function putInvoiceAuditTrail($test, array $data, string $prefix, $invoice)
{
    return $test->put(
        route($prefix.'.audit-trail.update', encrypt($invoice->code)),
        $data
    );
}

function invoiceAuditTrailPayload($test, array $overrides = [])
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
        'activity_description' => ['draft created'],
    ], $overrides);
}

function assertInvoiceUnifiedSave($test, string $prefix, string $category): void
{
    $invoice = makeInvoice($test, $category);

    $response = putInvoiceAuditTrail($test, invoiceAuditTrailPayload($test), $prefix, $invoice);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Audit trail saved.');

    $test->invoice = $invoice;
    $test->invoice->unsetRelation('statusFlags');
    $test->invoice->unsetRelation('latestStatus');

    expect($test->invoice->currentStatus()?->name)->toBe('For Review')
        ->and($test->invoice->assignees()->count())->toBe(2)
        ->and($test->invoice->reviews()->where('decision', 'reviewed')->count())->toBe(1)
        ->and($test->invoice->approvers()->where('type', 'preparer')->count())->toBe(1)
        ->and(
            Activity::where('subject_type', Invoice::class)
                ->where('subject_id', $test->invoice->id)
                ->where('description', 'draft created')
                ->count()
        )->toBe(1);
}

it('saves everything in one unified audit trail save for sales invoices', function () {
    assertInvoiceUnifiedSave($this, 'portal.backoffice.sales-invoices', 'sales');
});

it('saves everything in one unified audit trail save for service invoices', function () {
    assertInvoiceUnifiedSave($this, 'portal.backoffice.service-invoices', 'service');
});

it('saves everything in one unified audit trail save for progress billing invoices', function () {
    assertInvoiceUnifiedSave($this, 'portal.backoffice.progress-billing-invoices', 'progress-billing');
});

it('rejects conflicting reviewer and approver across invoice modules', function () {
    $invoice = makeInvoice($this, 'sales');
    $before = $invoice->statusFlags()->count();

    $response = putInvoiceAuditTrail(
        $this,
        invoiceAuditTrailPayload($this, ['approver' => [$this->reviewer->id]]),
        'portal.backoffice.sales-invoices',
        $invoice
    );

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect(session('error'))->toContain('The same user cannot be assigned as both Reviewer and Approver')
        ->and($invoice->assignees()->count())->toBe(0)
        ->and($invoice->statusFlags()->count())->toBe($before);
});
